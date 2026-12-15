/**
 * Rapi.in Unified Session & "Ingat Sesi Saya" Helper
 * Ensures clean separation between persistent sessions (remember=true -> localStorage)
 * and temporary browser-tab sessions (remember=false -> sessionStorage), with full cleanup on logout.
 */
(function (global) {
    'use strict';

    const TOKEN_KEY = 'rapiin_token';
    const USER_KEY = 'rapiin_user';
    const REMEMBER_KEY = 'rapiin_remember';

    function safeGet(storage, key) {
        try {
            return storage.getItem(key);
        } catch (e) {
            return null;
        }
    }

    function safeSet(storage, key, val) {
        try {
            storage.setItem(key, val);
        } catch (e) {}
    }

    function safeRemove(storage, key) {
        try {
            storage.removeItem(key);
        } catch (e) {}
    }

    const RapiinAuth = {
        escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        },

        safeMediaUrl(url) {
            const raw = String(url ?? '').trim();
            if (!raw) return '';
            if (raw.startsWith('/media/') || raw.startsWith('/storage/') || raw.startsWith('/api/') || raw.startsWith('/images/')) {
                return raw;
            }
            if (raw.startsWith('https://') || raw.startsWith('http://')) {
                return raw;
            }
            return '';
        },

        saveSession(token, user, remember) {
            const persist = Boolean(remember);
            this.clearSession();

            const target = persist ? global.localStorage : global.sessionStorage;
            safeSet(target, TOKEN_KEY, String(token || ''));
            if (user) {
                safeSet(target, USER_KEY, JSON.stringify(user));
            }
            if (persist) {
                safeSet(global.localStorage, REMEMBER_KEY, '1');
            }
        },

        getToken() {
            return safeGet(global.sessionStorage, TOKEN_KEY)
                || safeGet(global.localStorage, TOKEN_KEY)
                || '';
        },

        getUser() {
            const raw = safeGet(global.sessionStorage, USER_KEY)
                || safeGet(global.localStorage, USER_KEY);
            if (!raw) return null;
            try {
                return JSON.parse(raw);
            } catch (e) {
                return null;
            }
        },

        updateUser(user) {
            if (!user) return;
            const serialized = JSON.stringify(user);
            if (safeGet(global.sessionStorage, TOKEN_KEY)) {
                safeSet(global.sessionStorage, USER_KEY, serialized);
            }
            if (safeGet(global.localStorage, TOKEN_KEY)) {
                safeSet(global.localStorage, USER_KEY, serialized);
            }
        },

        isRemembered() {
            return safeGet(global.localStorage, REMEMBER_KEY) === '1'
                && Boolean(safeGet(global.localStorage, TOKEN_KEY));
        },

        clearSession() {
            safeRemove(global.localStorage, TOKEN_KEY);
            safeRemove(global.localStorage, USER_KEY);
            safeRemove(global.localStorage, REMEMBER_KEY);
            safeRemove(global.sessionStorage, TOKEN_KEY);
            safeRemove(global.sessionStorage, USER_KEY);
            safeRemove(global.sessionStorage, REMEMBER_KEY);
        },

        redirectByRole(user, verificationStatus, mode) {
            const isDesktop = mode === 'desktop';
            const prefix = isDesktop ? '/desktop' : '';
            const role = user && user.role;
            let target = prefix + '/customer/beranda';

            if (role === 'admin') {
                target = '/admin/dashboard';
            } else if (role === 'mitra') {
                const status = verificationStatus || (user && user.verification_status) || 'unverified';
                if (status === 'approved') {
                    target = prefix + '/mitra/dashboard';
                } else if (status === 'pending') {
                    target = prefix + '/mitra/pending';
                } else {
                    target = prefix + '/mitra/verifikasi';
                }
            }

            if (global.RapiinMotion && typeof global.RapiinMotion.navigateWithLoader === 'function') {
                global.RapiinMotion.navigateWithLoader(
                    target,
                    'Berhasil masuk!',
                    'Membuka dashboard Rapi.in...',
                    360
                );
                return;
            }
            global.location.replace(target);
        },

        async logout(loginUrl) {
            if (global.RapiinMotion && typeof global.RapiinMotion.showLoader === 'function') {
                global.RapiinMotion.showLoader('Mengakhiri sesi...', 'Sampai jumpa lagi di Rapi.in');
            }
            const token = this.getToken();
            if (token) {
                try {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': 'Bearer ' + token,
                        },
                    });
                } catch (e) {}
            }
            this.clearSession();
            const target = loginUrl || (global.location.pathname.startsWith('/desktop') ? '/desktop/login' : '/login');
            global.location.replace(target);
        },

        async restoreSavedSession(mode) {
            const params = new URLSearchParams(global.location.search);
            if (params.has('google_error') || params.get('logged_out') === '1') {
                return false;
            }

            const hasSessionToken = Boolean(safeGet(global.sessionStorage, TOKEN_KEY));
            const hasRememberedToken = this.isRemembered();
            if (!hasSessionToken && !hasRememberedToken) {
                // Clean any orphaned localStorage token when remember was NOT active
                if (safeGet(global.localStorage, TOKEN_KEY) && safeGet(global.localStorage, REMEMBER_KEY) !== '1') {
                    safeRemove(global.localStorage, TOKEN_KEY);
                    safeRemove(global.localStorage, USER_KEY);
                }
                return false;
            }

            const token = this.getToken();
            if (!token) return false;

            try {
                const res = await fetch('/api/me', {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token,
                    },
                });
                if (!res.ok) {
                    if (res.status === 401) {
                        this.clearSession();
                    }
                    return false;
                }
                const data = await res.json();
                if (data && data.user) {
                    this.updateUser(data.user);
                    this.redirectByRole(data.user, data.verification_status, mode);
                    return true;
                }
            } catch (e) {
                return false;
            }
            return false;
        },
    };

    global.RapiinAuth = RapiinAuth;

    // Auto-load global motion & animated logo loader on every page using rapiin-auth.js
    if (!global.RapiinMotion && global.document && !global.document.querySelector('script[src*="/js/rapiin-motion.js"]')) {
        const motionScript = global.document.createElement('script');
        motionScript.src = '/js/rapiin-motion.js?v=2.2';
        motionScript.defer = true;
        global.document.head.appendChild(motionScript);
    }
})(window);
