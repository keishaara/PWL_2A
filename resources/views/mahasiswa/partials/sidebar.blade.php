@php
$items = [
'dashboard' => ['Dashboard', route('dashboard'), 'fa-house'],
'events' => ['Katalog Acara', route('events.index'), 'fa-compass'],
'tickets' => ['E-Tiket Saya', route('tickets.index'), 'fa-ticket'],
'bookmarks' => ['Event Tersimpan', route('bookmarks.index'), 'fa-bookmark'],
'payments' => ['Status Pembayaran', route('payments.index'), 'fa-receipt'],
'profile' => ['Profil Mahasiswa', route('profile.show'), 'fa-user'],
];
@endphp

{{-- Overlay gelap di belakang drawer (khusus mobile) --}}
<div id="studentSidebarOverlay" onclick="toggleStudentSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-[45] hidden md:hidden"></div>

<aside id="studentSidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85%] -translate-x-full transition-transform duration-200 ease-out bg-white p-4 overflow-y-auto shadow-2xl shrink-0
                                 md:static md:z-auto md:w-64 md:max-w-none md:translate-x-0 md:bg-white md:border-r md:border-slate-200 md:px-4 md:py-8 md:overflow-visible md:shadow-none md:min-h-[calc(100vh-4rem)]">
    {{-- Header drawer mobile --}}
    <div class="flex items-center justify-between mb-4 md:hidden">
        <span class="text-sm font-bold text-brand-navy">Menu Mahasiswa</span>
        <button type="button" onclick="toggleStudentSidebar()" aria-label="Tutup menu" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-500 flex items-center justify-center transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <div class="md:sticky md:top-24">
        <nav class="space-y-0.5" aria-label="Navigasi mahasiswa">
            @foreach ($items as $key => [$label, $url, $icon])
                @php $isActive = ($active ?? '') === $key; @endphp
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
    function toggleStudentSidebar() {
        const sidebar = document.getElementById('studentSidebar');
        const overlay = document.getElementById('studentSidebarOverlay');
        const isDesktop = window.innerWidth >= 768;

        if (isDesktop) {
            // DI LAPTOP / DESKTOP: Sembunyikan sidebar agar konten utama otomatis melebar!
            sidebar.classList.toggle('md:hidden');

            // Simpan status ke memori browser agar pas pindah halaman tetap konsisten
            const isHidden = sidebar.classList.contains('md:hidden');
            localStorage.setItem('univents_sidebar_collapsed', isHidden ? '1' : '0');
        } else {
            // DI HP / MOBILE: Buka / tutup drawer dari samping
            const willOpen = sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !willOpen);
            overlay.classList.toggle('hidden', !willOpen);
            document.body.classList.toggle('overflow-hidden', willOpen);
        }
    }

    // Pas halaman dibuka di laptop, cek apakah user sebelumnya memilih sembunyikan sidebar
    document.addEventListener('DOMContentLoaded', function() {
        if (window.innerWidth >= 768 && localStorage.getItem('univents_sidebar_collapsed') === '1') {
            document.getElementById('studentSidebar')?.classList.add('md:hidden');
        }
    });

    // Menutup drawer saat tekan tombol ESC di keyboard
    document.addEventListener('keydown', function(e) {
        const sidebar = document.getElementById('studentSidebar');
        if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 768) {
            toggleStudentSidebar();
        }
    });
</script>