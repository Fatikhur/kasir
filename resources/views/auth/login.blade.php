<x-guest-layout title="Masuk ke Sistem Kasir">
    @php
        $storeName = \Illuminate\Support\Facades\Schema::hasTable('store_settings')
            ? \App\Models\StoreSetting::current()->store_name
            : config('app.name', 'KasirKita POS');
    @endphp

    <div class="w-full max-w-4xl bg-white border border-slate-800/40 shadow-2xl rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        <!-- Panel Kiri: Visual Kasir & Informasi Sistem POS -->
        <div class="hidden lg:flex lg:col-span-6 bg-slate-900 text-white p-8 flex-col justify-between relative overflow-hidden min-h-[500px]">
            <img src="{{ asset('images/login-pos.jpg') }}" alt="Meja Kasir Modern"
                 class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/75 via-slate-950/20 to-slate-950/90 pointer-events-none"></div>

            <!-- Baris Atas: Brand -->
            <div class="relative z-10 flex items-center">
                <span class="font-bold text-xl tracking-tight text-white">KasirKita</span>
            </div>

            <!-- Bawah: Tagline & Indikator 3 Bar -->
            <div class="relative z-10 space-y-4">
                <div>
                    <h2 id="login-slide-title" class="text-xl font-semibold leading-snug text-white">
                        Transaksi Cepat,<br>Pencatatan Akurat.
                    </h2>
                    <p id="login-slide-desc" class="text-xs text-slate-400 mt-1.5">
                        Kelola penjualan kasir, stok barang, dan laporan toko dalam satu sistem.
                    </p>
                </div>

                <div class="flex items-center gap-2" id="login-slide-dots">
                    <button type="button" data-slide="0" aria-label="Slide 1"
                            class="h-1.5 w-8 rounded-full bg-emerald-500 transition-all cursor-pointer"></button>
                    <button type="button" data-slide="1" aria-label="Slide 2"
                            class="h-1.5 w-5 rounded-full bg-slate-700 hover:bg-slate-600 transition-all cursor-pointer"></button>
                    <button type="button" data-slide="2" aria-label="Slide 3"
                            class="h-1.5 w-5 rounded-full bg-slate-700 hover:bg-slate-600 transition-all cursor-pointer"></button>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="lg:col-span-6 p-6 sm:p-10 flex flex-col justify-center">
            <!-- Brand Header Mobile -->
            <div class="flex items-center gap-3 mb-6 lg:hidden">
                <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-lg">
                    K
                </div>
                <div>
                    <p class="font-semibold text-sm text-slate-900">{{ $storeName }}</p>
                    <p class="text-xs text-slate-500">KasirKita POS</p>
                </div>
            </div>

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke Sistem</h1>
                <p class="text-sm text-slate-500 mt-1">
                    Gunakan akun Kasir, Admin, atau Superadmin Anda.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-700 mb-1.5">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-slate-300 bg-slate-50 focus:bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 outline-none transition-colors"
                           placeholder="nama@toko.id">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required
                               class="w-full rounded-lg border border-slate-300 bg-slate-50 focus:bg-white pl-3.5 pr-10 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600 outline-none transition-colors"
                               placeholder="Masukkan kata sandi">
                        <button type="button" id="toggle-password" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer">
                            <svg id="eye-open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                        <span>Ingat saya</span>
                    </label>
                    <span class="text-xs text-slate-400">Akses internal toko</span>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors cursor-pointer">
                    Masuk ke Kasir
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} KasirKita POS. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </div>

    <script>
        (function () {
            const toggleBtn = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    eyeOpen.classList.toggle('hidden', isPassword);
                    eyeClosed.classList.toggle('hidden', !isPassword);
                });
            }

            const slides = [
                {
                    title: 'Transaksi Cepat,<br>Pencatatan Akurat.',
                    desc: 'Kelola penjualan kasir, stok barang, dan laporan toko dalam satu sistem.'
                },
                {
                    title: 'Kontrol Stok &amp;<br>Laporan Laba Real-Time.',
                    desc: 'Pantau stok menipis, riwayat keluar-masuk barang, dan estimasi keuntungan harian.'
                },
                {
                    title: 'Pembayaran Tunai &amp;<br>QRIS Terverifikasi.',
                    desc: 'Hitung kembalian otomatis atau terima QRIS dinamis dengan cetak struk thermal.'
                }
            ];

            const titleEl = document.getElementById('login-slide-title');
            const descEl = document.getElementById('login-slide-desc');
            const dots = document.querySelectorAll('#login-slide-dots button');

            if (titleEl && descEl && dots.length) {
                let current = 0;

                function showSlide(index) {
                    current = index;
                    titleEl.innerHTML = slides[index].title;
                    descEl.textContent = slides[index].desc;
                    dots.forEach((dot, i) => {
                        if (i === index) {
                            dot.className = 'h-1.5 w-8 rounded-full bg-emerald-500 transition-all cursor-pointer';
                        } else {
                            dot.className = 'h-1.5 w-5 rounded-full bg-slate-700 hover:bg-slate-600 transition-all cursor-pointer';
                        }
                    });
                }

                dots.forEach((dot) => {
                    dot.addEventListener('click', function () {
                        showSlide(Number(this.dataset.slide));
                    });
                });

                setInterval(() => {
                    showSlide((current + 1) % slides.length);
                }, 5000);
            }
        })();
    </script>
</x-guest-layout>
