@php
    $items = [
        'events' => ['Dashboard Organisasi', route('organisasi.dashboard'), 'fa-gauge-high'],        'create_event'  => ['Buat Acara Baru', route('organisasi.events.create'), 'fa-circle-plus'],
        'payments'      => ['Verifikasi Pembayaran', route('organisasi.payments.index'), 'fa-receipt'],
        'attendance'    => ['Presensi Hari-H', route('organisasi.attendance.index'), 'fa-user-check'],
        'reviews'       => ['Rekap Ulasan', route('organisasi.reviews.index'), 'fa-star'],
        'profile'       => ['Profil Organisasi', route('organisasi.profile'), 'fa-user'],
    ];
@endphp

<div id="organisasiSidebarOverlay" onclick="toggleOrganisasiSidebar()" class="fixed inset-0 bg-brand-cyber/50 backdrop-blur-sm z-[45] hidden md:hidden"></div>

<aside id="organisasiSidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85%] -translate-x-full transition-transform duration-200 ease-out bg-white p-4 overflow-y-auto shadow-2xl shrink-0
                                md:static md:z-auto md:w-64 md:max-w-none md:translate-x-0 md:bg-white md:border-r md:border-slate-200 md:px-4 md:py-8 md:overflow-visible md:shadow-none md:min-h-[calc(100vh-4rem)]">
    <div class="flex items-center justify-between mb-4 md:hidden">
        <span class="font-display text-sm font-bold text-brand-navy">Menu penyelenggara</span>
        <button type="button" onclick="toggleOrganisasiSidebar()" aria-label="Tutup menu" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="md:sticky md:top-24">
    <nav class="space-y-0.5" aria-label="Navigasi penyelenggara">
        @foreach ($items as $key => [$label, $url, $icon])
            @php $isActive = ($active ?? 'events') === $key; @endphp
            <a href="{{ $url }}" @if($isActive) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-[14px] transition {{ $isActive ? 'bg-brand-blue/10 font-semibold text-brand-navy' : 'font-medium text-slate-600 hover:text-brand-navy hover:bg-brand-warm' }}">
                <i class="fa-solid {{ $icon }} w-4 text-center text-[13px] {{ $isActive ? 'text-brand-blue' : 'text-slate-400' }}"></i>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="mt-3 pt-3 border-t border-slate-100" data-confirm-logout>
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[14px] font-medium text-slate-500 hover:text-brand-coral hover:bg-brand-warm transition text-left">
            <i class="fa-solid fa-right-from-bracket w-4 text-center text-[13px]"></i>
            <span>Keluar akun</span>
        </button>
    </form>
    </div>
</aside>

<script>
    function toggleOrganisasiSidebar() {
        const sidebar = document.getElementById('organisasiSidebar');
        const overlay = document.getElementById('organisasiSidebarOverlay');
        if (!sidebar) return;

        const isDesktop = window.innerWidth >= 768;

        if (isDesktop) {
            // Sembunyikan sidebar di Desktop agar halaman otomatis melebar!
            sidebar.classList.toggle('md:hidden');
            const isHidden = sidebar.classList.contains('md:hidden');
            localStorage.setItem('univents_org_sidebar_collapsed', isHidden ? '1' : '0');
        } else {
            // Mode drawer di mobile (HP)
            const willOpen = sidebar.classList.contains('-translate-x-full');
            if (willOpen) {
                sidebar.classList.remove('-translate-x-full');
                if (overlay) overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                if (overlay) overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('organisasiSidebar');
        if (sidebar && window.innerWidth >= 768 && localStorage.getItem('univents_org_sidebar_collapsed') === '1') {
            sidebar.classList.add('md:hidden');
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const sidebar = document.getElementById('organisasiSidebar');
            if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                toggleOrganisasiSidebar();
            }
        }
    });
</script>