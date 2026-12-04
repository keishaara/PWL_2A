@php
$items = [
'verification' => ['Dashboard Admin', route('admin.dashboard'), 'fa-gauge-high'], 'transactions' => ['Monitoring Transaksi', route('admin.transactions.index'), 'fa-chart-line'],
'categories' => ['Kelola Kategori', route('admin.categories.index'), 'fa-tags'],
'users' => ['Kelola Pengguna', route('admin.users.index'), 'fa-users'],
'profile' => ['Profil Admin', route('admin.profile'), 'fa-user'],
];
@endphp

{{-- Overlay gelap di belakang drawer (khusus mobile) --}}
<div id="adminSidebarOverlay" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[45] hidden md:hidden"></div>

<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85%] -translate-x-full transition-transform duration-200 ease-out bg-white p-4 overflow-y-auto shadow-2xl shrink-0
                               md:static md:z-auto md:w-64 md:max-w-none md:translate-x-0 md:bg-white md:border-r md:border-slate-200 md:px-4 md:py-8 md:overflow-visible md:shadow-none md:min-h-[calc(100vh-4rem)]">
    {{-- Header drawer mobile --}}
    <div class="flex items-center justify-between mb-4 md:hidden">
        <span class="text-sm font-bold text-brand-navy">Menu Administrator</span>
        <button type="button" onclick="toggleAdminSidebar()" aria-label="Tutup menu" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="md:sticky md:top-24">
        <nav class="space-y-0.5" aria-label="Navigasi administrator">
            @foreach ($items as $key => [$label, $url, $icon])
            @php $isActive = ($active ?? 'verification') === $key; @endphp
            <a href="{{ $url }}" @if($isActive) aria-current="page" @endif
                class="flex items-center gap-3 px-3 py-2 rounded-lg text-[14px] transition {{ $isActive ? 'bg-brand-blue/10 font-semibold text-brand-navy' : 'font-medium text-slate-600 hover:text-brand-navy hover:bg-slate-100/70' }}">
                <i class="fa-solid {{ $icon }} w-4 text-center text-[13px] {{ $isActive ? 'text-brand-blue' : 'text-slate-400' }}"></i>
                <span>{{ $label }}</span>
            </a>
            @endforeach
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="mt-3 pt-3 border-t border-slate-200/70" data-confirm-logout>
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-[14px] font-medium text-slate-500 hover:text-brand-coral hover:bg-slate-100/70 transition text-left">
                <i class="fa-solid fa-right-from-bracket w-4 text-center text-[13px]"></i>
                <span>Keluar akun</span>
            </button>
        </form>
    </div>
</aside>

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminSidebarOverlay');
        const isDesktop = window.innerWidth >= 768;

        if (isDesktop) {
            sidebar.classList.toggle('md:hidden');
            const isHidden = sidebar.classList.contains('md:hidden');
            localStorage.setItem('univents_admin_sidebar_collapsed', isHidden ? '1' : '0');
        } else {
            const willOpen = sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !willOpen);
            overlay.classList.toggle('hidden', !willOpen);
            document.body.classList.toggle('overflow-hidden', willOpen);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('adminSidebar');
        if (sidebar && window.innerWidth >= 768 && localStorage.getItem('univents_admin_sidebar_collapsed') === '1') {
            sidebar.classList.add('md:hidden');
        }
    });

    document.addEventListener('keydown', function(e) {
        const sidebar = document.getElementById('adminSidebar');
        if (e.key === 'Escape' && sidebar && !sidebar.classList.contains('-translate-x-full')) {
            toggleAdminSidebar();
        }
    });
</script>