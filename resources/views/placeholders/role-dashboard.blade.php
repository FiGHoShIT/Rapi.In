<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $title }} - Rapi.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0"
        rel="stylesheet">
    <style>
        body, button, a, p, h1, h2, span:not(.material-symbols-outlined) {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined', sans-serif !important;
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-[#0B3154] min-h-screen flex flex-col items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
        <div class="flex flex-col items-center text-center mb-6">
            <img alt="Rapi.in Logo" class="w-14 h-14 object-contain mb-3" src="/images/logo-rapiin.png">
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#2E9E5B]/10 text-[#2E9E5B] text-xs font-semibold mb-2">
                <span class="material-symbols-outlined text-[14px]">eco</span>
                {{ $badge }}
            </span>
            <h1 class="text-xl font-semibold text-[#0B3154]">{{ $title }}</h1>
            <p class="text-sm text-slate-500 mt-1">{{ $subtitle }}</p>
        </div>

        <div class="rounded-xl bg-[#F8FAFC] p-4 mb-5 text-sm space-y-2" id="user-info">
            <p class="text-slate-500 text-center">Memuat informasi akun...</p>
        </div>

        <button
            class="w-full h-11 rounded-full bg-[#0077CC] hover:bg-[#005ea3] text-white font-medium text-sm transition-colors flex items-center justify-center gap-2"
            id="logout-btn" type="button">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span>Keluar</span>
        </button>
    </div>

    <script>
        const expectedRole = @json($expectedRole);
        const apiEndpoint = @json($apiEndpoint ?? '/api/me');

        async function loadCurrentUser() {
            const token = localStorage.getItem('rapiin_token');
            const infoEl = document.getElementById('user-info');

            if (!token) {
                window.location.href = '{{ route('login') }}';
                return;
            }

            try {
                const response = await fetch(apiEndpoint, {
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                    },
                });

                if (response.status === 401) {
                    localStorage.removeItem('rapiin_token');
                    localStorage.removeItem('rapiin_user');
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                const data = await response.json();

                if (response.status === 403 && data.redirect_to) {
                    window.location.replace(data.redirect_to);
                    return;
                }

                if (!response.ok) {
                    window.location.href = '{{ route('login') }}';
                    return;
                }

                const user = data.user;
                localStorage.setItem('rapiin_user', JSON.stringify(user));

                infoEl.innerHTML = '';
                const rows = [
                    { label: 'Nama', value: user.name || '-', extraClass: 'font-medium text-[#0B3154]' },
                    { label: 'Kontak', value: user.email || user.phone || '-', extraClass: 'font-medium text-[#0B3154]' },
                    { label: 'Peran', value: user.role || '-', extraClass: 'font-semibold uppercase text-[#2E9E5B]' },
                ];
                if (user.verification_status) {
                    rows.push({
                        label: 'Status Verifikasi',
                        value: user.verification_status,
                        extraClass: 'font-semibold uppercase text-[#2E9E5B]',
                    });
                }
                rows.forEach((row) => {
                    const div = document.createElement('div');
                    div.className = 'flex justify-between';
                    const labelSpan = document.createElement('span');
                    labelSpan.className = 'text-slate-500';
                    labelSpan.textContent = row.label;
                    const valueSpan = document.createElement('span');
                    valueSpan.className = row.extraClass;
                    valueSpan.textContent = row.value;
                    div.append(labelSpan, valueSpan);
                    infoEl.appendChild(div);
                });
            } catch (error) {
                infoEl.innerHTML = '<p class="text-red-600 text-center">Gagal memuat data akun.</p>';
            }
        }

        document.getElementById('logout-btn').addEventListener('click', async function () {
            const token = localStorage.getItem('rapiin_token');
            if (token) {
                try {
                    await fetch('/api/logout', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${token}`,
                        },
                    });
                } catch (e) {
                    // ignore network error on logout
                }
            }
            localStorage.removeItem('rapiin_token');
            localStorage.removeItem('rapiin_user');
            window.location.href = '{{ route('login') }}';
        });

        loadCurrentUser();
    </script>
</body>

</html>
