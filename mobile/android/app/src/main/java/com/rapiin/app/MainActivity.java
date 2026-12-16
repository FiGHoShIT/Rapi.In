package com.rapiin.app;

import android.content.ActivityNotFoundException;
import android.content.Context;
import android.content.Intent;
import android.content.SharedPreferences;
import android.net.Uri;
import android.os.Bundle;
import android.print.PrintAttributes;
import android.print.PrintDocumentAdapter;
import android.print.PrintManager;
import android.webkit.CookieManager;
import android.webkit.JavascriptInterface;
import android.webkit.WebResourceError;
import android.webkit.WebResourceRequest;
import android.webkit.WebResourceResponse;
import android.webkit.WebSettings;
import android.webkit.WebView;
import android.widget.Toast;
import androidx.activity.OnBackPressedCallback;
import androidx.core.view.WindowCompat;
import com.getcapacitor.Bridge;
import com.getcapacitor.BridgeActivity;
import com.getcapacitor.BridgeWebViewClient;
import java.io.IOException;
import java.net.HttpURLConnection;
import java.net.SocketTimeoutException;
import java.net.URL;
import java.net.URLEncoder;
import java.nio.charset.StandardCharsets;
import java.util.Arrays;
import java.util.HashSet;
import java.util.Locale;
import java.util.Set;
import java.util.concurrent.ExecutorService;
import java.util.concurrent.Executors;

public class MainActivity extends BridgeActivity {

    private static final String PREFS_NAME = "rapiin_android_prefs";
    private static final String KEY_CUSTOM_SERVER_URL = "custom_server_url";
    private static final String APP_USER_AGENT_TOKEN = "RapiInAndroidApp/2.0";
    private static final long BACK_PRESS_EXIT_WINDOW_MS = 2000L;
    private static final int PROBE_TIMEOUT_LOCAL_MS = 4500;
    private static final int PROBE_TIMEOUT_CLOUD_MS = 45000;

    private static final Set<String> ROOT_PATHS = new HashSet<>(Arrays.asList(
        "/",
        "/index.html",
        "/login",
        "/customer/beranda",
        "/customer/mitra",
        "/customer/kalkulator",
        "/customer/riwayat",
        "/customer/profil",
        "/mitra/dashboard",
        "/mitra/pendapatan",
        "/mitra/profil",
        "/offline.html"
    ));

    private final ExecutorService probeExecutor = Executors.newSingleThreadExecutor();
    private long lastBackPressMs = 0L;

    @Override
    protected void onCreate(Bundle savedInstanceState) {
        super.onCreate(savedInstanceState);

        // Pastikan layout tidak tertutup status bar / navigation bar pada Android 15 (Funtouch OS, dll.)
        WindowCompat.setDecorFitsSystemWindows(getWindow(), true);

        Bridge bridge = getBridge();
        if (bridge == null || bridge.getWebView() == null) {
            return;
        }

        WebView webView = bridge.getWebView();
        configureWebView(webView);
        installCustomWebViewClient(bridge, webView);
        installBackNavigationHandler(webView);

        // Jika aplikasi dibuka kembali dari deep-link OAuth Google (com.rapiin.app://auth-callback?code=...)
        if (handleAuthDeepLinkIntent(getIntent())) {
            return;
        }

        // Muat ulang layar lokal index.html setelah RapiInNative siap agar probe berjalan segera
        webView.loadUrl(getLocalAssetUrl("index.html"));
    }

    @Override
    protected void onNewIntent(Intent intent) {
        super.onNewIntent(intent);
        setIntent(intent);
        handleAuthDeepLinkIntent(intent);
    }

    private boolean handleAuthDeepLinkIntent(Intent intent) {
        if (intent == null || intent.getData() == null) {
            return false;
        }
        Uri data = intent.getData();
        if (!"com.rapiin.app".equalsIgnoreCase(data.getScheme()) || !"auth-callback".equalsIgnoreCase(data.getHost())) {
            return false;
        }
        String code = data.getQueryParameter("code");
        if (code == null || code.trim().isEmpty()) {
            return false;
        }
        String encodedCode = code.trim();
        try {
            encodedCode = URLEncoder.encode(code.trim(), StandardCharsets.UTF_8.name());
        } catch (Exception ignored) {
            // fallback to raw code
        }
        String handoffUrl = getActiveServerUrl() + "/auth/google/apk-handoff?code=" + encodedCode;
        runOnUiThread(() -> {
            WebView wv = getBridge() != null ? getBridge().getWebView() : null;
            if (wv != null) {
                wv.loadUrl(handoffUrl);
            }
        });
        return true;
    }

    @Override
    public void onPause() {
        CookieManager.getInstance().flush();
        super.onPause();
    }

    @Override
    public void onStop() {
        CookieManager.getInstance().flush();
        super.onStop();
    }

    @Override
    public void onDestroy() {
        probeExecutor.shutdownNow();
        super.onDestroy();
    }

    private void configureWebView(WebView webView) {
        WebSettings settings = webView.getSettings();
        settings.setDomStorageEnabled(true);
        settings.setDatabaseEnabled(true);
        settings.setGeolocationEnabled(true);
        settings.setAllowFileAccess(BuildConfig.DEBUG);
        settings.setSupportMultipleWindows(false);
        settings.setMediaPlaybackRequiresUserGesture(false);

        if (!BuildConfig.DEBUG) {
            WebView.setWebContentsDebuggingEnabled(false);
        }

        String ua = settings.getUserAgentString();
        if (ua != null && !ua.contains("RapiInAndroidApp")) {
            settings.setUserAgentString(ua + " " + APP_USER_AGENT_TOKEN);
        }

        CookieManager cookieManager = CookieManager.getInstance();
        cookieManager.setAcceptCookie(true);
        cookieManager.setAcceptThirdPartyCookies(webView, BuildConfig.DEBUG);

        webView.addJavascriptInterface(new RapiInNativeBridge(), "RapiInNative");
    }

    private void installCustomWebViewClient(Bridge bridge, WebView webView) {
        webView.setWebViewClient(new BridgeWebViewClient(bridge) {
            @Override
            public boolean shouldOverrideUrlLoading(WebView view, WebResourceRequest request) {
                return handleUrlNavigation(request.getUrl());
            }

            @Deprecated
            @Override
            public boolean shouldOverrideUrlLoading(WebView view, String url) {
                return handleUrlNavigation(Uri.parse(url));
            }

            @Override
            public void onReceivedError(WebView view, WebResourceRequest request, WebResourceError error) {
                if (request != null && request.isForMainFrame()) {
                    String desc = error != null && error.getDescription() != null
                        ? error.getDescription().toString()
                        : "Koneksi terputus";
                    openOfflinePage("Gagal memuat halaman Rapi.In (" + desc + ").");
                    return;
                }
                super.onReceivedError(view, request, error);
            }

            @Override
            public void onReceivedHttpError(WebView view, WebResourceRequest request, WebResourceResponse errorResponse) {
                if (request != null && request.isForMainFrame() && errorResponse != null) {
                    int status = errorResponse.getStatusCode();
                    if (status == 502 || status == 503 || status == 504) {
                        openOfflinePage("Server Rapi.In sedang tidak tersedia (HTTP " + status + ").");
                    }
                }
            }

            private boolean handleUrlNavigation(Uri uri) {
                if (uri == null) {
                    return false;
                }

                String scheme = uri.getScheme() != null ? uri.getScheme().toLowerCase(Locale.ROOT) : "";
                String host = uri.getHost() != null ? uri.getHost().toLowerCase(Locale.ROOT) : "";

                if ("data".equals(scheme) || "blob".equals(scheme) || "about".equals(scheme)) {
                    return false;
                }

                if (
                    "tel".equals(scheme)
                    || "mailto".equals(scheme)
                    || "geo".equals(scheme)
                    || "whatsapp".equals(scheme)
                    || isExternalAppHost(host, uri.getPath())
                ) {
                    openExternalUri(uri);
                    return true;
                }

                // Izinkan navigasi dalam WebView untuk host server aktif (kecuali Google OAuth yang harus dibuka di browser sistem)
                String activeHost = extractHost(getActiveServerUrl());
                if (!host.isEmpty() && host.equalsIgnoreCase(activeHost)) {
                    String path = uri.getPath() != null ? uri.getPath() : "";
                    if (path.startsWith("/auth/google/redirect")) {
                        Uri externalOauthUri = uri.buildUpon()
                            .appendQueryParameter("source", "apk")
                            .build();
                        openExternalUri(externalOauthUri);
                        return true;
                    }
                    return false;
                }

                // Izinkan host lokal Capacitor (index.html & offline.html)
                String localHost = extractHost(bridge.getLocalUrl());
                if (!host.isEmpty() && host.equalsIgnoreCase(localHost)) {
                    return false;
                }

                return bridge.launchIntent(uri);
            }
        });
    }

    private void installBackNavigationHandler(WebView webView) {
        getOnBackPressedDispatcher().addCallback(this, new OnBackPressedCallback(true) {
            @Override
            public void handleOnBackPressed() {
                String currentUrl = webView.getUrl();
                boolean isRootScreen = isPrimaryRootUrl(currentUrl);

                if (!isRootScreen && webView.canGoBack()) {
                    webView.goBack();
                    return;
                }

                long now = System.currentTimeMillis();
                if (now - lastBackPressMs < BACK_PRESS_EXIT_WINDOW_MS) {
                    finish();
                } else {
                    lastBackPressMs = now;
                    Toast.makeText(
                        MainActivity.this,
                        "Tekan sekali lagi untuk keluar dari Rapi.In",
                        Toast.LENGTH_SHORT
                    ).show();
                }
            }
        });
    }

    private void runServerProbeAndLoad() {
        final String baseUrl = getActiveServerUrl();
        final boolean isHttps = baseUrl.toLowerCase(Locale.ROOT).startsWith("https://");
        final int probeTimeoutMs = isHttps ? PROBE_TIMEOUT_CLOUD_MS : PROBE_TIMEOUT_LOCAL_MS;

        probeExecutor.execute(() -> {
            String errorReason = null;
            HttpURLConnection conn = null;
            try {
                URL probeUrl = new URL(baseUrl + "/up");
                conn = (HttpURLConnection) probeUrl.openConnection();
                conn.setRequestMethod("GET");
                conn.setConnectTimeout(probeTimeoutMs);
                conn.setReadTimeout(probeTimeoutMs);
                conn.setInstanceFollowRedirects(true);
                conn.setRequestProperty("User-Agent", APP_USER_AGENT_TOKEN);
                int code = conn.getResponseCode();
                if (code < 200 || code >= 500) {
                    errorReason = "Server merespons dengan kode HTTP " + code + ".";
                }
            } catch (SocketTimeoutException e) {
                errorReason = isHttps
                    ? "Server Rapi.In sedang bersiap atau koneksi internet melambat. Ketuk Coba Lagi beberapa saat lagi."
                    : "Waktu tunggu habis saat menghubungi " + baseUrl + ". Pastikan server Laravel berjalan dengan --host=0.0.0.0 --port=8000 dan HP berada di Wi-Fi yang sama.";
            } catch (IOException e) {
                errorReason = isHttps
                    ? "Tidak dapat terhubung ke server Rapi.In. Periksa koneksi internet Anda lalu coba lagi."
                    : "Tidak dapat menjangkau " + baseUrl + ". Pastikan server Laravel aktif, firewall mengizinkan port 8000, dan alamat IP benar.";
            } finally {
                if (conn != null) {
                    conn.disconnect();
                }
            }

            final String finalError = errorReason;
            runOnUiThread(() -> {
                if (isFinishing() || isDestroyed()) {
                    return;
                }
                if (finalError == null) {
                    WebView wv = getBridge() != null ? getBridge().getWebView() : null;
                    if (wv != null) {
                        wv.loadUrl(buildEntryUrl(baseUrl));
                    }
                } else {
                    openOfflinePage(finalError);
                }
            });
        });
    }

    private void openOfflinePage(String reason) {
        runOnUiThread(() -> {
            WebView wv = getBridge() != null ? getBridge().getWebView() : null;
            if (wv == null) {
                return;
            }
            String target = getLocalAssetUrl("offline.html");
            if (reason != null && !reason.trim().isEmpty()) {
                try {
                    target = target + "?reason=" + URLEncoder.encode(reason, StandardCharsets.UTF_8.name());
                } catch (Exception ignored) {
                    // fallback without query
                }
            }
            wv.loadUrl(target);
        });
    }

    private String getLocalAssetUrl(String assetPath) {
        Bridge bridge = getBridge();
        String base = (bridge != null && bridge.getLocalUrl() != null && !bridge.getLocalUrl().isEmpty())
            ? bridge.getLocalUrl().replaceAll("/+$", "")
            : "http://localhost";
        String cleanPath = assetPath.replaceAll("^/+", "");
        return base + "/" + cleanPath;
    }

    private boolean isPrimaryRootUrl(String url) {
        if (url == null || url.isEmpty()) {
            return true;
        }
        try {
            String path = Uri.parse(url).getPath();
            if (path == null || path.isEmpty()) {
                return true;
            }
            if (path.length() > 1 && path.endsWith("/")) {
                path = path.substring(0, path.length() - 1);
            }
            return ROOT_PATHS.contains(path);
        } catch (Exception e) {
            return false;
        }
    }

    private boolean isExternalAppHost(String host, String path) {
        if (host == null || host.isEmpty()) {
            return false;
        }
        if (
            host.equals("wa.me")
            || host.endsWith(".whatsapp.com")
            || host.equals("whatsapp.com")
            || host.equals("maps.app.goo.gl")
            || host.equals("maps.google.com")
        ) {
            return true;
        }
        return (host.equals("www.google.com") || host.equals("google.com"))
            && path != null
            && path.startsWith("/maps");
    }

    private void openExternalUri(Uri uri) {
        try {
            Intent intent = new Intent(Intent.ACTION_VIEW, uri);
            intent.addFlags(Intent.FLAG_ACTIVITY_NEW_TASK);
            startActivity(intent);
        } catch (ActivityNotFoundException e) {
            Toast.makeText(
                this,
                "Aplikasi pendukung tidak ditemukan untuk membuka tautan ini.",
                Toast.LENGTH_SHORT
            ).show();
        }
    }

    private String getDefaultServerUrl() {
        try {
            String fromRes = getString(R.string.rapiin_default_server_url);
            if (fromRes != null && !fromRes.trim().isEmpty()) {
                return stripEntryPath(fromRes);
            }
        } catch (Exception ignored) {
            // fallback
        }
        return "http://10.153.72.75:8000";
    }

    private String getCustomServerUrl() {
        SharedPreferences prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
        return prefs.getString(KEY_CUSTOM_SERVER_URL, "");
    }

    private String getActiveServerUrl() {
        // Release builds are strictly locked to the official compiled server URL (SEC-07)
        if (!BuildConfig.DEBUG) {
            return getDefaultServerUrl();
        }
        String custom = getCustomServerUrl();
        if (custom != null && !custom.trim().isEmpty()) {
            return stripEntryPath(custom.trim());
        }
        return getDefaultServerUrl();
    }

    private boolean isWebViewOnLocalOrigin() {
        final String[] currentUrlHolder = new String[1];
        final java.util.concurrent.CountDownLatch latch = new java.util.concurrent.CountDownLatch(1);
        runOnUiThread(() -> {
            try {
                WebView wv = getBridge() != null ? getBridge().getWebView() : null;
                currentUrlHolder[0] = wv != null ? wv.getUrl() : "";
            } finally {
                latch.countDown();
            }
        });
        try {
            latch.await(1500, java.util.concurrent.TimeUnit.MILLISECONDS);
        } catch (InterruptedException ignored) {
            return false;
        }
        String currentHost = extractHost(currentUrlHolder[0]);
        String localHost = getBridge() != null ? extractHost(getBridge().getLocalUrl()) : "localhost";
        return !currentHost.isEmpty() && currentHost.equalsIgnoreCase(localHost);
    }

    private String stripEntryPath(String rawUrl) {
        String cleaned = rawUrl.trim().replaceAll("/+$", "");
        if (cleaned.endsWith("/login")) {
            cleaned = cleaned.substring(0, cleaned.length() - "/login".length());
        }
        return cleaned;
    }

    private String buildEntryUrl(String baseUrl) {
        return stripEntryPath(baseUrl) + "/login";
    }

    private String extractHost(String url) {
        if (url == null || url.isEmpty()) {
            return "";
        }
        try {
            String host = Uri.parse(url).getHost();
            return host != null ? host : "";
        } catch (Exception e) {
            return "";
        }
    }

    private class RapiInNativeBridge {
        @JavascriptInterface
        public boolean canChangeServerUrl() {
            return BuildConfig.DEBUG;
        }

        @JavascriptInterface
        public String getAppVersion() {
            return BuildConfig.VERSION_NAME;
        }

        @JavascriptInterface
        public boolean isHttpsServer() {
            return getActiveServerUrl().toLowerCase(Locale.ROOT).startsWith("https://");
        }

        @JavascriptInterface
        public String getServerUrl() {
            return getActiveServerUrl();
        }

        @JavascriptInterface
        public String getDefaultServerUrl() {
            return MainActivity.this.getDefaultServerUrl();
        }

        @JavascriptInterface
        public void probeAndConnect() {
            if (!isWebViewOnLocalOrigin()) {
                return;
            }
            runServerProbeAndLoad();
        }

        @JavascriptInterface
        public void setServerUrl(String url) {
            // Strictly disabled on Release builds and non-local web origins (SEC-07)
            if (!BuildConfig.DEBUG || !isWebViewOnLocalOrigin() || url == null) {
                return;
            }
            String normalized = stripEntryPath(url);
            if (!normalized.startsWith("http://") && !normalized.startsWith("https://")) {
                return;
            }
            SharedPreferences prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            prefs.edit().putString(KEY_CUSTOM_SERVER_URL, normalized).apply();

            runOnUiThread(() -> {
                WebView wv = getBridge() != null ? getBridge().getWebView() : null;
                if (wv != null) {
                    wv.loadUrl(getLocalAssetUrl("index.html"));
                }
            });
        }

        @JavascriptInterface
        public void resetServerUrl() {
            if (!BuildConfig.DEBUG || !isWebViewOnLocalOrigin()) {
                return;
            }
            SharedPreferences prefs = getSharedPreferences(PREFS_NAME, Context.MODE_PRIVATE);
            prefs.edit().remove(KEY_CUSTOM_SERVER_URL).apply();

            runOnUiThread(() -> {
                WebView wv = getBridge() != null ? getBridge().getWebView() : null;
                if (wv != null) {
                    wv.loadUrl(getLocalAssetUrl("index.html"));
                }
            });
        }

        @JavascriptInterface
        public void retry() {
            if (!isWebViewOnLocalOrigin()) {
                return;
            }
            runOnUiThread(() -> {
                WebView wv = getBridge() != null ? getBridge().getWebView() : null;
                if (wv != null) {
                    wv.loadUrl(getLocalAssetUrl("index.html"));
                }
            });
        }

        @JavascriptInterface
        public void printPage() {
            runOnUiThread(() -> {
                WebView wv = getBridge() != null ? getBridge().getWebView() : null;
                PrintManager printManager = (PrintManager) getSystemService(Context.PRINT_SERVICE);
                if (wv == null || printManager == null) {
                    Toast.makeText(
                        MainActivity.this,
                        "Layanan cetak tidak tersedia pada perangkat ini.",
                        Toast.LENGTH_SHORT
                    ).show();
                    return;
                }
                String jobName = "Invoice-RapiIn";
                PrintDocumentAdapter adapter = wv.createPrintDocumentAdapter(jobName);
                printManager.print(jobName, adapter, new PrintAttributes.Builder().build());
            });
        }
    }
}
