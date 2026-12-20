const fs = require('fs');
const path = require('path');

function loadEnvFile(filePath) {
  const result = {};
  if (!fs.existsSync(filePath)) {
    return result;
  }
  const lines = fs.readFileSync(filePath, 'utf8').split(/\r?\n/);
  for (const rawLine of lines) {
    const line = rawLine.trim();
    if (!line || line.startsWith('#')) continue;
    const eqIndex = line.indexOf('=');
    if (eqIndex === -1) continue;
    const key = line.slice(0, eqIndex).trim();
    let value = line.slice(eqIndex + 1).trim();
    if (
      (value.startsWith('"') && value.endsWith('"')) ||
      (value.startsWith("'") && value.endsWith("'"))
    ) {
      value = value.slice(1, -1);
    }
    result[key] = value;
  }
  return result;
}

const fileEnv = loadEnvFile(path.join(__dirname, '.env'));
const serverUrl = (
  process.env.RAPIIN_SERVER_URL ||
  fileEnv.RAPIIN_SERVER_URL ||
  'http://10.153.72.75:8000'
).replace(/\/+$/, '');

const allowCleartextEnv =
  process.env.RAPIIN_ALLOW_CLEARTEXT ?? fileEnv.RAPIIN_ALLOW_CLEARTEXT ?? '';
const isHttp = serverUrl.startsWith('http://');
const cleartext =
  allowCleartextEnv === '' ? isHttp : allowCleartextEnv.toLowerCase() === 'true';

let serverHost = '10.153.72.75';
try {
  serverHost = new URL(serverUrl).hostname;
} catch (_) {
  // fallback to default host
}

const allowNavigation = Array.from(
  new Set([
    serverHost,
    '10.0.2.2',
    'localhost',
    '127.0.0.1',
    '192.168.*',
    '10.*',
    '172.*',
    'rapi-in.biz.id',
    '*.rapi-in.biz.id',
    '*.rapiin.id',
    '*.rapi.in',
    '*.vercel.app',
    '*.hf.space',
    '*.onrender.com',
    '*.railway.app',
    '*.fly.dev',
  ])
);

// Selaraskan default server URL ke strings.xml agar MainActivity selalu membaca nilai terbaru
const stringsXmlPath = path.join(
  __dirname,
  'android',
  'app',
  'src',
  'main',
  'res',
  'values',
  'strings.xml'
);
if (fs.existsSync(stringsXmlPath)) {
  const escapedUrl = serverUrl
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');
  let xml = fs.readFileSync(stringsXmlPath, 'utf8');
  if (xml.includes('name="rapiin_default_server_url"')) {
    xml = xml.replace(
      /<string name="rapiin_default_server_url">[^<]*<\/string>/,
      `<string name="rapiin_default_server_url">${escapedUrl}</string>`
    );
  } else {
    xml = xml.replace(
      '</resources>',
      `    <string name="rapiin_default_server_url">${escapedUrl}</string>\n</resources>`
    );
  }
  fs.writeFileSync(stringsXmlPath, xml, 'utf8');
}

/** @type {import('@capacitor/cli').CapacitorConfig} */
const config = {
  appId: 'com.rapiin.app',
  appName: 'Rapi.In',
  webDir: 'www',
  server: {
    // Boot langsung dari aset lokal (www/index.html) agar tidak pernah layar putih;
    // Release HTTPS otomatis memakai androidScheme 'https' & menonaktifkan cleartext/debugging (SEC-07).
    cleartext,
    androidScheme: isHttp ? 'http' : 'https',
    allowNavigation,
  },
  android: {
    allowMixedContent: cleartext,
    captureInput: true,
    webContentsDebuggingEnabled: cleartext,
    appendUserAgent: 'RapiInAndroidApp/2.0',
    backgroundColor: '#FFFFFF',
  },
  plugins: {
    SplashScreen: {
      launchShowDuration: 500,
      launchAutoHide: true,
      backgroundColor: '#FFFFFF',
      androidSplashResourceName: 'splash',
      androidScaleType: 'CENTER_INSIDE',
      showSpinner: false,
    },
    StatusBar: {
      style: 'DARK',
      backgroundColor: '#F8FAFC',
      overlaysWebView: false,
    },
  },
};

module.exports = config;
