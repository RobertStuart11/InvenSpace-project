<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — InvenSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-slate-50 text-slate-800 antialiased">

<div class="min-h-screen lg:flex">

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full bg-white border-r border-slate-200 flex flex-col transition-transform duration-200 lg:static lg:translate-x-0">

        {{-- Logo --}}
        <div class="h-16 flex items-center gap-2.5 px-5 border-b border-slate-100">
            <img src="{{ asset('images/logoapp.png') }}" alt="Logo" class="h-10 w-auto object-contain">
            <div>
                <div class="text-sm font-semibold text-slate-900">InvenSpace</div>
                <div class="text-[11px] text-slate-500 -mt-0.5">Inventaris Sekolah</div>
            </div>
        </div>

        {{-- Menu Navigasi --}}
        <nav class="flex-1 overflow-y-auto p-3 space-y-1 text-sm">
            @php
                $userRole = auth()->user()->role->nama_role;

                // Hitung request pending untuk notifikasi Admin
                $pendingRequests = 0;
                if ($userRole === 'admin') {
                    $pendingRequests = \App\Models\ItemRequest::where('status', 'pending')->count();
                }

                $nav = [
                    ['route' => 'preview.dashboard',       'label' => 'Dashboard',    'icon' => 'dashboard'],
                    ['route' => 'preview.items',           'label' => 'Data Barang',  'icon' => 'box'],
                    ['route' => 'preview.loans',           'label' => 'Peminjaman',   'icon' => 'arrow-right'],
                    ['route' => 'preview.complaints',      'label' => 'Komplain',     'icon' => 'exclamation'],
                ];

                // Menu Request (Guru & Admin)
                if (in_array($userRole, ['admin', 'guru'])) {
                    $nav[] = ['route' => 'preview.requests', 'label' => 'Request Barang', 'icon' => 'clock', 'badge' => $pendingRequests];
                }

                // Menu Khusus Admin
                if ($userRole === 'admin') {
                    $nav[] = ['route' => 'preview.stock-mutations', 'label' => 'Mutasi Stok', 'icon' => 'arrows'];
                    $nav[] = ['route' => 'preview.restocks', 'label' => 'Pesanan Pengadaan', 'icon' => 'truck'];
                    $nav[] = ['route' => 'preview.users', 'label' => 'Pengguna', 'icon' => 'users'];
                }

                $current = request()->route()?->getName();
            @endphp

            @foreach($nav as $n)
                @php $active = $current === $n['route']; @endphp
                <a href="{{ route($n['route']) }}"
                   class="flex items-center justify-between rounded-lg px-3 py-2 transition
                          {{ $active ? 'bg-indigo-50 text-indigo-700 font-medium' : 'text-slate-600 hover:bg-slate-100' }}">
                    <div class="flex items-center gap-3">
                        <x-icon :name="$n['icon']" class="w-5 h-5 {{ $active ? 'text-indigo-600' : 'text-slate-400' }}" />
                        <span>{{ $n['label'] }}</span>
                    </div>
                    {{-- Badge Notifikasi Request --}}
                    @if(isset($n['badge']) && $n['badge'] > 0)
                        <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $n['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- ===== CARD LANGGANAN SIDEBAR ===== --}}
        <div class="px-3 pb-3 mt-auto">
            <div class="bg-gradient-to-br from-indigo-600 to-blue-700 rounded-xl p-4 text-white shadow-lg relative overflow-hidden">
                <div class="absolute -top-4 -right-4 w-16 h-16 bg-white/10 rounded-full blur-md"></div>
                <div class="absolute -bottom-4 -left-4 w-12 h-12 bg-white/10 rounded-full blur-md"></div>

                <div class="relative z-10 flex items-center gap-2 mb-3">
                    <div class="w-6 h-6 rounded-md bg-yellow-400/20 flex items-center justify-center border border-yellow-400/30">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-yellow-300"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" /></svg>
                    </div>
                    <div class="text-[13px] font-bold tracking-wide">Coba Gratis 30 Hari</div>
                </div>

                <div class="relative z-10 space-y-2 mb-3">
                    {{-- Bulanan --}}
                    <div data-plan="bulanan" class="plan-box bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg p-2 flex justify-between items-center cursor-pointer transition-all">
                        <div>
                            <div class="text-[11px] font-semibold">Bulanan</div>
                            <div class="text-[9px] text-blue-200">Ops: Rp5.000.000</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-white">Rp150.000<span class="text-[9px] font-normal text-blue-200">/user</span></div>
                        </div>
                    </div>
                    {{-- Tahunan --}}
                    <div data-plan="tahunan" class="plan-box bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg p-2 flex justify-between items-center relative cursor-pointer transition-all">
                        <div class="absolute -top-2 -right-1 bg-yellow-400 text-yellow-900 text-[8px] font-bold px-1.5 py-0.5 rounded shadow-sm">
                            HEMAT
                        </div>
                        <div>
                            <div class="text-[11px] font-semibold">Tahunan</div>
                            <div class="text-[9px] text-blue-200">Ops: Rp58.500.000</div>
                        </div>
                        <div class="text-right">
                            <div class="text-xs font-bold text-white">Rp1.650.000<span class="text-[9px] font-normal text-blue-200">/user</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- ===== AKHIR CARD LANGGANAN ===== --}}

        {{-- ===== PROFIL USER (DINAMIS) ===== --}}
        <div class="p-3 border-t border-slate-100">
            <div class="flex items-center gap-3 p-2 rounded-lg bg-slate-50">
                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold text-sm">
                    {{ auth()->user()->initial }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-slate-800 truncate">{{ auth()->user()->nama }}</div>
                    <div class="text-xs text-slate-500 truncate">@ {{ auth()->user()->username }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" title="Keluar" class="p-1.5 rounded-md hover:bg-white text-slate-400 hover:text-slate-600">
                        <x-icon name="logout" class="w-4 h-4" />
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div id="overlay" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden" onclick="toggleSidebar()"></div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white/90 backdrop-blur border-b border-slate-200 flex items-center px-4 sm:px-6 gap-3 sticky top-0 z-20">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-slate-100" aria-label="Buka menu">
                <x-icon name="menu" class="w-5 h-5" />
            </button>
            <div class="flex-1 min-w-0">
                <h1 class="text-base sm:text-lg font-semibold text-slate-900 truncate">@yield('title', 'Dashboard')</h1>
                <p class="text-xs text-slate-500 truncate hidden sm:block">@yield('subtitle', 'Selamat datang di InvenSpace')</p>
            </div>
            <div class="flex items-center gap-2">
                @yield('actions')
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            {{-- Tampilkan Pesan Error Validasi --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                    <div class="font-bold mb-1">Terdapat kesalahan pada input Anda:</div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Notifikasi Sukses --}}
            @if(session('success'))
                <div id="flash-success" class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm transition-opacity duration-500">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Notifikasi Error --}}
            @if(session('error'))
                <div id="flash-error" class="mb-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm transition-opacity duration-500">
                    {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="px-6 py-4 text-xs text-slate-400 border-t border-slate-200 bg-white">
            &copy; {{ date('Y') }} InvenSpace · Laravel {{ app()->version() }}
        </footer>
    </div>
</div>

{{-- ===== MODAL PEMBAYARAN ===== --}}
<div id="paymentModal" class="fixed inset-0 z-[60] hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-opacity duration-300">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full relative transform transition-transform duration-300 scale-95 overflow-hidden" id="paymentCard">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-900">Konsultasi Pembayaran</h3>
            <button id="closePaymentModal" class="p-1.5 text-slate-400 hover:text-slate-700 bg-white hover:bg-slate-100 rounded-full border border-slate-200 transition-colors">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div class="p-6">
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 mb-6">
                <div class="flex justify-between items-center mb-3 pb-3 border-b border-slate-200">
                    <div>
                        <div id="modalPlanType" class="text-[10px] font-bold text-indigo-600 uppercase tracking-wider mb-0.5">Paket Tahunan</div>
                        <div class="text-sm font-semibold text-slate-800">InvenSpace Premium</div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-slate-900"><span id="modalPlanPrice">Rp1.650.000</span> <span class="text-xs font-normal text-slate-500">/user</span></div>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <div class="flex justify-between text-xs text-slate-600">
                        <span>Langganan (1 Pengguna)</span>
                        <span id="modalSubtotal">Rp1.650.000</span>
                    </div>
                    <div class="flex justify-between text-xs text-slate-600">
                        <span>Biaya Operasional (<span id="modalOpsType">Tahunan</span>)</span>
                        <span id="modalOpsPrice">Rp58.500.000</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold text-indigo-700 pt-2 border-t border-slate-200 mt-2">
                        <span>Total Tagihan</span>
                        <span id="modalTotal">Rp60.150.000</span>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <h4 class="text-xs font-bold text-slate-700 mb-3 uppercase tracking-wider">Hubungi melalui WhatsApp</h4>
                <div class="flex flex-col items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-center sm:flex-row sm:text-left">
                    <canvas
                        id="whatsapp-payment-qr"
                        data-phone="6285735806745"
                        data-plan="Tahunan"
                        data-total="60.150.000"
                        width="144"
                        height="144"
                        role="img"
                        aria-label="Kode QR untuk membuka chat WhatsApp"
                    ></canvas>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">Pindai untuk mulai chat</p>
                        <p class="mt-1 text-xs text-slate-500">QR ini membuka percakapan WhatsApp, bukan QR pembayaran.</p>
                        <p data-qr-fallback class="mt-2 hidden text-xs text-rose-600">QR gagal dibuat. Gunakan tombol WhatsApp.</p>
                    </div>
                </div>
            </div>
            <a
                data-whatsapp-payment-link
                href="https://wa.me/6285735806745?text={{ urlencode('Halo, saya ingin berkonsultasi mengenai paket InvenSpace.') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex w-full items-center justify-center rounded-xl bg-indigo-600 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30 transition-colors hover:bg-indigo-700"
            >Chat via WhatsApp</a>
        </div>
    </div>
</div>

<script>
    // Auto-hide flash messages
    document.addEventListener('DOMContentLoaded', () => {
        const flashSuccess = document.getElementById('flash-success');
        const flashError = document.getElementById('flash-error');

        if (flashSuccess) {
            setTimeout(() => {
                flashSuccess.style.opacity = '0';
                setTimeout(() => flashSuccess.remove(), 500);
            }, 3000); // Hilang setelah 3 detik
        }

        if (flashError) {
            setTimeout(() => {
                flashError.style.opacity = '0';
                setTimeout(() => flashError.remove(), 500);
            }, 3000);
        }
    });

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('overlay').classList.toggle('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const planBoxes = document.querySelectorAll('.plan-box');
        const modal = document.getElementById('paymentModal');
        const card = document.getElementById('paymentCard');
        const closeBtn = document.getElementById('closePaymentModal');

        const pricing = {
            'bulanan': { type: 'Bulanan', price: '150.000', ops: '5.000.000', total: '5.150.000' },
            'tahunan': { type: 'Tahunan', price: '1.650.000', ops: '58.500.000', total: '60.150.000' }
        };

        planBoxes.forEach(box => {
            box.addEventListener('click', () => {
                const planKey = box.getAttribute('data-plan');
                const data = pricing[planKey];

                document.getElementById('modalPlanType').innerText = `Paket ${data.type}`;
                document.getElementById('modalPlanPrice').innerText = `Rp${data.price}`;
                document.getElementById('modalSubtotal').innerText = `Rp${data.price}`;
                document.getElementById('modalOpsType').innerText = data.type;
                document.getElementById('modalOpsPrice').innerText = `Rp${data.ops}`;
                document.getElementById('modalTotal').innerText = `Rp${data.total}`;
                window.dispatchEvent(new CustomEvent('payment:plan-selected', {
                    detail: { plan: data.type, total: data.total },
                }));

                modal.classList.remove('hidden');
                setTimeout(() => card.classList.remove('scale-95'), 10);
            });
        });

        const closeModal = () => {
            card.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 200);
        };

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    });
</script>
@stack('scripts')
</body>
</html>
