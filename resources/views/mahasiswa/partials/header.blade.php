<header class="w-full bg-brand-navy border-b border-white/10 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            @auth
            <button type="button" onclick="toggleStudentSidebar()" title="Klik untuk Buka/Tutup Sidebar" class="focus:outline-none hover:scale-105 transition">
                <img src="{{ asset('images/univents-logo.png') }}" alt="Univents" class="h-8 w-auto object-contain">
            </button>
            @else
            <a href="{{ url('/') }}" class="focus:outline-none hover:scale-105 transition">
                <img src="{{ asset('images/univents-logo.png') }}" alt="Univents" class="h-8 w-auto object-contain">
            </a>
            @endauth
            <a href="{{ Auth::check() ? route('dashboard') : url('/') }}" class="text-xl font-extrabold tracking-tight text-white hover:opacity-90 transition">
                Uni<span class="text-[#1E90FF]">vents</span>
            </a>
            @auth
            <span class="hidden sm:inline-block ml-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#1E90FF]/20 text-[#1E90FF] border border-[#1E90FF]/30 uppercase tracking-wider">Mahasiswa</span>
            @endauth
            @if(isset($title) && $title)
            <div class="hidden sm:block h-5 w-[1px] bg-white/20 ml-1"></div>
            <span class="hidden sm:inline-block text-xs font-semibold text-[#1E90FF]">{{ $title }}</span>
            @endif
        </div>

        @php
        $recentNotifications = Auth::check() ? Auth::user()->inAppNotifications()->latest()->take(5)->get() : collect();
        $unreadNotifications = Auth::check() ? Auth::user()->inAppNotifications()->where('is_read', false)->count() : 0;
        @endphp
        <div class="flex items-center gap-4">
            @auth
            <details class="relative">
                <summary class="relative list-none cursor-pointer w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition" aria-label="Notifikasi">
                    <i class="fa-solid fa-bell"></i>
                    @if ($unreadNotifications)
                    <span class="absolute -top-1 -right-1 min-w-4 h-4 px-1 rounded-full bg-brand-coral text-[9px] font-bold text-white flex items-center justify-center">{{ $unreadNotifications }}</span>
                    @endif
                </summary>
                <div class="absolute right-0 mt-3 w-80 max-w-[calc(100vw-2rem)] bg-white rounded-xl border border-slate-200 shadow-xl p-3 text-brand-navy z-50">
                    <h2 class="px-2 py-1 text-xs font-extrabold">Notifikasi</h2>
                    @forelse ($recentNotifications as $notification)
                    <div class="p-2 rounded-lg {{ $notification->is_read ? '' : 'bg-blue-50' }}">
                        <p class="text-xs font-bold">{{ $notification->title }}</p>
                        <p class="text-[11px] text-slate-600 mt-1">{{ $notification->message }}</p>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                            @unless ($notification->is_read)
                            <form action="{{ route('notifications.read', $notification) }}" method="POST">
                                @csrf
                                <button class="text-[10px] font-bold text-brand-navy hover:underline">Tandai dibaca</button>
                            </form>
                            @endunless
                        </div>
                    </div>
                    @empty
                    <p class="p-2 text-xs text-slate-500">Belum ada notifikasi.</p>
                    @endforelse
                </div>
            </details>
            <a href="{{ route('profile.show') }}" class="flex items-center gap-2.5 text-xs font-semibold text-white/90 hover:text-white transition">
                <div class="w-8 h-8 rounded-full bg-[#1E90FF]/20 border border-[#1E90FF]/50 flex items-center justify-center text-[#1E90FF] font-bold text-xs">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="hidden md:inline font-medium text-white">{{ Auth::user()->name }}</span>
            </a>
            @else
            {{-- Kalau belum login (tamu), tampilkan tombol Masuk / Daftar --}}
            <a href="{{ route('login') }}" class="text-xs font-bold text-white hover:text-[#1E90FF] transition">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-[#1E90FF] hover:bg-blue-600 text-white transition shadow-sm">
                Daftar
            </a>
            @endauth
        </div>
    </div>
</header>

@include('partials.idle-timeout')
@include('partials.logout-confirm')