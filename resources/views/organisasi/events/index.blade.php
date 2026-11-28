<!DOCTYPE html>
<html lang="id">

<head>
    @include('organisasi.partials.head')
    <title>Acara Saya - Penyelenggara Univents</title>
<<<<<<< HEAD
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Bricolage Grotesque"', 'sans-serif'],
                        sans: ['Figtree', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            navy: '#14213D',
                            coral: '#FF6B5B',
                            blue: '#1E90FF',
                            cyber: '#121E38',
                            warm: '#F8F6F1',
                            amber: '#FCCC6B',
                        },
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-brand-warm text-brand-cyber antialiased min-h-screen flex flex-col justify-between font-sans">
=======
</head>

<body class="bg-brand-warmBg text-brand-navy antialiased min-h-screen flex flex-col justify-between">
>>>>>>> a9de101ddffbe198577d6f1e0dfd0a5d20421422

    @include('organisasi.partials.header', ['title' => 'Manajemen Acara'])

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @include('organisasi.partials.sidebar', ['active' => 'events'])

        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 pt-10 pb-10">
            <div class="max-w-6xl mx-auto">

            {{-- Judul --}}
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
                <div>
                    <h1 class="font-display text-2xl font-extrabold tracking-tight text-brand-navy leading-none">Acara saya</h1>
                    @php
                        $parts = [];
                        if ($stats['approved'] > 0) $parts[] = $stats['approved'] . ' acara tayang di katalog';
                        if ($stats['pending'] > 0) $parts[] = $stats['pending'] . ' menunggu admin';
                        if ($stats['rejected'] > 0) $parts[] = $stats['rejected'] . ' perlu diperbaiki';
                    @endphp
                    <p class="text-sm text-slate-600 mt-2">{{ $stats['all'] == 0 ? 'Belum ada acara. Mulai dari yang pertama.' : implode(', ', $parts) . '.' }}</p>
                </div>
<<<<<<< HEAD
                <a href="{{ route('organisasi.events.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-brand-coral hover:bg-[#F0584A] text-white text-sm font-display font-bold transition">
                    <i class="fa-solid fa-plus text-sm"></i>
                    <span>Buat acara</span>
=======
                <a href="{{ route('organisasi.events.create') }}"
                   class="inline-flex items-center gap-2 bg-brand-blue hover:bg-[#1a7fe8] text-white rounded-xl px-4 py-2.5 text-xs font-bold transition shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Acara Baru</span>
>>>>>>> a9de101ddffbe198577d6f1e0dfd0a5d20421422
                </a>
            </div>

            @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

<<<<<<< HEAD
            {{-- Ringkasan pengelola: acara berikutnya + perlu perhatian --}}
            @php
                $upcoming = $events->where('status', 'approved')
                    ->filter(fn ($e) => $e->start_date && $e->start_date->isFuture())
                    ->sortBy('start_date');
                $next = $upcoming->first();
                $daysLeft = $next ? (int) now()->startOfDay()->diffInDays($next->start_date->copy()->startOfDay()) : null;
                $nextQuota = $next ? max((int) $next->quota, 0) : 0;
                $nextFilled = ($next && $nextQuota > 0 && $next->participants_count > 0)
                    ? min(10, (int) ceil($next->participants_count / $nextQuota * 10)) : 0;
                $totalPeserta = $events->sum('participants_count');

                $alerts = collect();
                foreach ($events->where('status', 'rejected') as $e) {
                    $alerts->push(['title' => $e->title, 'meta' => 'Ditolak · Perbaiki', 'url' => route('organisasi.events.edit', $e->id)]);
                }
                foreach ($upcoming as $e) {
                    $d = (int) now()->startOfDay()->diffInDays($e->start_date->copy()->startOfDay());
                    $q = max((int) $e->quota, 0);
                    if ($d <= 7 && $q > 0 && $e->participants_count / $q < 0.2) {
                        $alerts->push(['title' => $e->title, 'meta' => 'H-' . $d . ' · ' . $e->participants_count . '/' . $q, 'url' => route('organisasi.events.participants', $e->id)]);
                    }
                }
                if ($stats['pending'] > 0) {
                    $alerts->push(['title' => $stats['pending'] . ' acara menunggu admin', 'meta' => 'Lihat', 'url' => route('organisasi.dashboard', ['status' => 'pending'])]);
                }
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-5 lg:items-stretch gap-3 mb-6">
                {{-- Acara berikutnya --}}
                <div class="lg:col-span-3 lg:h-56 rounded-xl bg-brand-cyber text-white p-4 flex flex-col justify-between gap-3">
                    @if($next)
                    <div class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-xs text-white/60">Acara berikutnya</p>
                            <h2 class="font-display text-lg font-bold leading-snug mt-0.5 line-clamp-2">{{ $next->title }}</h2>
                            <p class="text-[13px] text-white/70 mt-1">
                                {{ $next->start_date->format('d M Y, H.i') }} · {{ $next->location }}
                            </p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-display text-3xl font-extrabold leading-none text-brand-amber">{{ $daysLeft === 0 ? 'Hari ini' : 'H-' . $daysLeft }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="flex gap-0.5" aria-hidden="true">
                                @for($i = 1; $i <= 10; $i++)
                                <span class="w-1.5 h-3 rounded-sm {{ $i <= $nextFilled ? 'bg-brand-amber' : 'bg-white/15' }}"></span>
                                @endfor
                            </span>
                            <span class="text-xs text-white/80">{{ $next->participants_count }} dari {{ $next->quota }} kursi</span>
                        </div>
                        <a href="{{ route('organisasi.events.participants', $next->id) }}" class="px-3 py-1.5 rounded-md bg-white/10 hover:bg-white/20 text-[13px] font-medium transition">Lihat peserta</a>
                    </div>
                    @else
                    <div>
                        <p class="text-xs text-white/60">Acara berikutnya</p>
                        <h2 class="font-display text-lg font-bold mt-0.5">Belum ada acara mendatang</h2>
                        <p class="text-[13px] text-white/70 mt-1">Acara yang sudah disetujui dan belum berlangsung akan muncul di sini.</p>
                    </div>
                    <div>
                        <a href="{{ route('organisasi.events.create') }}" class="inline-block px-3 py-1.5 rounded-md bg-brand-amber text-brand-navy text-[13px] font-semibold">Buat acara</a>
                    </div>
                    @endif
                    <p class="text-xs text-white/50 border-t border-white/10 pt-3">{{ $totalPeserta }} peserta terdaftar di semua acara pada halaman ini</p>
                </div>

                {{-- Perlu perhatian --}}
                <div class="lg:col-span-2 lg:h-56 rounded-xl bg-white border border-slate-200/80 p-4 flex flex-col">
                    <p class="font-display font-bold text-brand-navy text-sm">Perlu perhatian</p>
                    @if($alerts->isEmpty())
                    <p class="text-[13px] text-slate-600 mt-2">Tidak ada yang mendesak. Semua acara berjalan sesuai rencana.</p>
                    @else
                    <p class="text-xs text-slate-500 mt-0.5">Acara dekat yang masih sepi, atau perlu tindakanmu.</p>
                    <ul class="mt-2 divide-y divide-slate-100 flex-1 min-h-0 overflow-y-auto">
                        @foreach($alerts as $alert)
                        <li>
                            <a href="{{ $alert['url'] }}" class="group flex items-center justify-between gap-3 py-2">
                                <span class="truncate text-[13px] font-medium text-brand-navy group-hover:underline">{{ $alert['title'] }}</span>
                                <span class="shrink-0 text-xs text-slate-500">{{ $alert['meta'] }}</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
=======
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">

                <div class="relative bg-white rounded-2xl border border-slate-200 shadow-sm p-4 pl-6 overflow-hidden">
                    <span class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl bg-brand-blue"></span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Acara</span>
                    <span class="text-2xl font-extrabold text-brand-navy mt-1 block">{{ $stats['all'] }}</span>
                    <i class="fa-solid fa-layer-group absolute right-4 bottom-3 text-slate-100 text-2xl"></i>
          
                <div class="relative bg-white rounded-2xl border border-slate-200 shadow-sm p-4 pl-6 overflow-hidden">
                    <span class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl bg-amber-400"></span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Menunggu Admin</span>
                    <span class="text-2xl font-extrabold text-amber-600 mt-1 block">{{ $stats['pending'] }}</span>
                    <i class="fa-solid fa-hourglass-half absolute right-4 bottom-3 text-slate-100 text-2xl"></i>
                </div>

                <div class="relative bg-white rounded-2xl border border-slate-200 shadow-sm p-4 pl-6 overflow-hidden">
                    <span class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl bg-emerald-500"></span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Disetujui</span>
                    <span class="text-2xl font-extrabold text-emerald-600 mt-1 block">{{ $stats['approved'] }}</span>
                    <i class="fa-solid fa-circle-check absolute right-4 bottom-3 text-slate-100 text-2xl"></i>
                </div>

                <div class="relative bg-white rounded-2xl border border-slate-200 shadow-sm p-4 pl-6 overflow-hidden">
                    <span class="absolute left-0 top-0 bottom-0 w-1 rounded-l-2xl bg-brand-coral"></span>
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Ditolak</span>
                    <span class="text-2xl font-extrabold text-brand-coral mt-1 block">{{ $stats['rejected'] }}</span>
                    <i class="fa-solid fa-circle-xmark absolute right-4 bottom-3 text-slate-100 text-2xl"></i>
>>>>>>> a9de101ddffbe198577d6f1e0dfd0a5d20421422
                </div>

            </div>

<<<<<<< HEAD
            {{-- Filter status --}}
            @php
                $tabs = [
                    ['label' => 'Semua', 'status' => null, 'count' => $stats['all']],
                    ['label' => 'Menunggu', 'status' => 'pending', 'count' => $stats['pending']],
                    ['label' => 'Disetujui', 'status' => 'approved', 'count' => $stats['approved']],
                    ['label' => 'Ditolak', 'status' => 'rejected', 'count' => $stats['rejected']],
                ];
            @endphp
            <nav class="flex items-center gap-1.5 mb-4 overflow-x-auto" aria-label="Filter status acara">
                @foreach($tabs as $tab)
                @php $isActive = request('status') === $tab['status']; @endphp
                <a href="{{ $tab['status'] ? route('organisasi.dashboard', ['status' => $tab['status']]) : route('organisasi.dashboard') }}"
                    class="px-3 py-1 rounded-full text-[13px] font-medium whitespace-nowrap transition {{ $isActive ? 'bg-brand-navy text-white' : 'text-slate-600 hover:bg-white' }}">
                    {{ $tab['label'] }}
                    <span class="{{ $isActive ? 'text-white/60' : 'text-slate-400' }}">{{ $tab['count'] }}</span>
=======
            <div class="flex items-center gap-2 mb-6 text-xs font-semibold overflow-x-auto pb-1">
                <a href="{{ route('organisasi.dashboard') }}"
                   class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ !request('status') ? 'bg-brand-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-navy' }}">
                    Semua ({{ $stats['all'] }})
                </a>
                <a href="{{ route('organisasi.dashboard', ['status' => 'pending']) }}"
                   class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request('status') === 'pending' ? 'bg-brand-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-navy' }}">
                    Menunggu ({{ $stats['pending'] }})
                </a>
                <a href="{{ route('organisasi.dashboard', ['status' => 'approved']) }}"
                   class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request('status') === 'approved' ? 'bg-brand-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-navy' }}">
                    Disetujui ({{ $stats['approved'] }})
                </a>
                <a href="{{ route('organisasi.dashboard', ['status' => 'rejected']) }}"
                   class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ request('status') === 'rejected' ? 'bg-brand-navy text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-brand-navy' }}">
                    Ditolak ({{ $stats['rejected'] }})
>>>>>>> a9de101ddffbe198577d6f1e0dfd0a5d20421422
                </a>
                @endforeach
            </nav>

            {{-- Daftar tiket --}}
            <div class="space-y-2.5">
                @forelse($events as $event)
                @php
                    $stub = match ($event->status) {
                        'approved' => 'bg-brand-blue text-white',
                        'rejected' => 'bg-brand-coral text-brand-navy',
                        default => 'bg-brand-amber text-brand-navy',
                    };
                    $stamp = match ($event->status) {
                        'approved' => 'text-brand-navy border-brand-blue',
                        'rejected' => 'text-brand-navy border-brand-coral',
                        default => 'text-brand-navy border-brand-amber',
                    };
                    $statusLabel = match ($event->status) {
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => 'Menunggu admin',
                    };
                    $quota = max((int) $event->quota, 0);
                    $filled = ($quota > 0 && $event->participants_count > 0)
                        ? min(10, (int) ceil($event->participants_count / $quota * 10))
                        : 0;
                @endphp

                <article class="relative flex flex-col sm:flex-row bg-white rounded-xl border border-slate-200/80">

                    {{-- Stub tanggal --}}
                    <div class="sm:w-20 shrink-0 flex sm:flex-col items-center justify-center gap-2 sm:gap-0 px-3 py-2.5 rounded-t-xl sm:rounded-tr-none sm:rounded-l-xl {{ $stub }}">
                        @if($event->start_date)
                        <span class="font-display text-2xl font-extrabold leading-none">{{ $event->start_date->format('d') }}</span>
                        <span class="text-xs font-semibold sm:mt-0.5">{{ $event->start_date->format('M Y') }}</span>
                        <span class="text-[11px] opacity-80 sm:mt-1 ml-auto sm:ml-0">{{ $event->start_date->format('H.i') }}</span>
                        @else
                        <span class="font-display text-2xl font-bold">-</span>
                        @endif
                    </div>

                    {{-- Sobekan --}}
                    <div class="hidden sm:block relative w-0 my-0 border-l-2 border-dashed border-slate-300">
                        <span class="absolute -top-1.5 -left-1.5 w-3 h-3 rounded-full bg-brand-warm border border-slate-200/80 [clip-path:inset(50%_0_0_0)]"></span>
                        <span class="absolute -bottom-1.5 -left-1.5 w-3 h-3 rounded-full bg-brand-warm border border-slate-200/80 [clip-path:inset(0_0_50%_0)]"></span>
                    </div>

                    {{-- Isi tiket --}}
                    <div class="flex-1 min-w-0 px-4 py-3 flex flex-col gap-2">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="font-display text-base font-bold text-brand-navy leading-snug">{{ $event->title }}</h3>
                                <p class="text-[13px] text-slate-600 mt-0.5">
                                    <i class="fa-solid fa-location-dot text-slate-400 mr-1.5"></i>{{ $event->location }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $event->category->name ?? 'Tanpa kategori' }}
                                    <span class="mx-1 text-slate-300">/</span>
                                    {{ $event->isPaid() ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                                </p>
                            </div>
                            <span class="shrink-0 -rotate-3 border-[1.5px] rounded px-2 py-0.5 font-display text-xs font-bold {{ $stamp }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        @if($event->status === 'rejected' && $event->rejection_reason)
                        <p class="text-[13px] text-slate-700 bg-brand-coral/10 rounded-md px-3 py-1.5">
                            <span class="font-semibold">Catatan admin:</span> {{ $event->rejection_reason }}
                        </p>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            {{-- Kursi --}}
                            <a href="{{ route('organisasi.events.participants', $event->id) }}" class="group flex items-center gap-3">
                                <span class="flex gap-0.5" aria-hidden="true">
                                    @for($i = 1; $i <= 10; $i++)
                                    <span class="w-1.5 h-3 rounded-sm {{ $i <= $filled ? 'bg-brand-blue' : 'bg-brand-navy/10' }}"></span>
                                    @endfor
                                </span>
                                <span class="text-xs text-slate-600 group-hover:text-brand-navy group-hover:underline">
                                    {{ $event->participants_count }} dari {{ $event->quota }} kursi
                                </span>
                            </a>

                            {{-- Aksi --}}
                            <div class="flex items-center gap-3 text-[13px] font-medium">
                                @if($event->status === 'approved')
                                <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="text-brand-blue hover:underline" title="Acara yang sudah disetujui tidak bisa diedit">
                                    Lihat di katalog <i class="fa-solid fa-arrow-up-right-from-square text-[11px] ml-0.5"></i>
                                </a>
                                @else
                                <a href="{{ route('organisasi.events.edit', $event->id) }}" class="text-brand-blue hover:underline">Edit</a>
                                <form action="{{ route('organisasi.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Hapus acara ini? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-brand-coral hover:underline">Hapus</button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
                @empty
                <div class="rounded-xl border-2 border-dashed border-slate-300 py-10 text-center">
                    <p class="font-display text-xl font-bold text-brand-navy">Belum ada tiket di sini</p>
                    <p class="text-slate-600 mt-1">Acara dengan status ini akan muncul setelah kamu membuatnya.</p>
                    <a href="{{ route('organisasi.events.create') }}" class="inline-block mt-4 font-semibold text-brand-blue hover:underline">Buat acara</a>
                </div>
                @endforelse
            </div>

<<<<<<< HEAD
            @if($events->hasPages())
            <div class="pt-6">
                {{ $events->links() }}
=======
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="p-4 text-[11px] uppercase tracking-wider text-slate-400 font-bold">Acara</th>
                                <th class="p-4 text-[11px] uppercase tracking-wider text-slate-400 font-bold">Kategori &amp; Tipe</th>
                                <th class="p-4 text-[11px] uppercase tracking-wider text-slate-400 font-bold">Jadwal &amp; Peserta</th>
                                <th class="p-4 text-[11px] uppercase tracking-wider text-slate-400 font-bold">Status Verifikasi</th>
                                <th class="p-4 text-[11px] uppercase tracking-wider text-slate-400 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($events as $event)
                            <tr class="hover:bg-slate-50/50 transition">

                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        @if($event->banner)
                                        <img src="{{ asset('storage/' . $event->banner) }}"
                                             class="w-12 h-12 rounded-xl object-cover border border-slate-100 shrink-0"
                                             alt="{{ $event->title }}">
                                        @else
                                        <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-100 flex items-center justify-center text-slate-300 shrink-0">
                                            <i class="fa-regular fa-image text-lg"></i>
                                        </div>
                                        @endif
                                        <div>
                                            <h4 class="font-bold text-brand-navy text-sm leading-snug">{{ $event->title }}</h4>
                                            <p class="text-[11px] text-slate-400 mt-0.5">
                                                <i class="fa-solid fa-location-dot mr-1"></i>{{ $event->location }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px] block w-fit mb-1">
                                        {{ $event->category->name ?? '-' }}
                                    </span>
                                    <span class="text-[11px] font-bold {{ $event->isPaid() ? 'text-amber-600' : 'text-emerald-600' }}">
                                        {{ $event->isPaid() ? 'Rp ' . number_format($event->price, 0, ',', '.') : 'Gratis' }}
                                    </span>
                                </td>

                                <td class="p-4">
                                    <p class="font-semibold text-slate-700 text-xs">
                                        {{ $event->start_date ? $event->start_date->format('d M Y, H:i') : '-' }}
                                    </p>
                                    <a href="{{ route('organisasi.events.participants', $event->id) }}"
                                       class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-blue hover:underline mt-0.5">
                                        <i class="fa-solid fa-users"></i>
                                        Peserta: {{ $event->participants_count }}/{{ $event->quota }}
                                    </a>
                                </td>

                                <td class="p-4">
                                    @if($event->status === 'approved')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-emerald-50 text-emerald-600 border-emerald-200">
                                        <i class="fa-solid fa-circle-check"></i> Disetujui
                                    </span>
                                    @elseif($event->status === 'rejected')
                                    <div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-rose-50 text-brand-coral border-rose-200">
                                            <i class="fa-solid fa-circle-xmark"></i> Ditolak
                                        </span>
                                        @if($event->rejection_reason)
                                        <p class="text-[10px] text-brand-coral mt-1 italic max-w-xs">"{{ $event->rejection_reason }}"</p>
                                        @endif
                                    </div>
                                    @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border bg-amber-50 text-amber-600 border-amber-200">
                                        <i class="fa-solid fa-hourglass-half"></i> Menunggu Admin
                                    </span>
                                    @endif
                                </td>

                                <td class="p-4 text-center">
                                    @if($event->status === 'approved')
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-400 border border-slate-200">
                                            <i class="fa-solid fa-lock text-[10px]"></i>
                                            <span>Terkunci</span>
                                        </span>
                                        <a href="{{ route('events.show', $event->slug) }}" target="_blank"
                                           class="p-1.5 rounded-lg text-slate-400 hover:text-brand-navy hover:bg-slate-100 transition"
                                           title="Lihat di Katalog Publik">
                                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                        </a>
                                        <a href="{{ route('organisasi.events.participants', $event->id) }}"
                                           class="p-1.5 rounded-lg text-emerald-600 hover:bg-emerald-50 transition"
                                           title="Lihat Peserta">
                                            <i class="fa-solid fa-users text-xs"></i>
                                        </a>
                                    </div>
                                    @else
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('organisasi.events.edit', $event->id) }}"
                                           class="p-2 rounded-lg bg-blue-50 hover:bg-blue-100 text-brand-blue transition"
                                           title="Edit Acara">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form action="{{ route('organisasi.events.destroy', $event->id) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus acara ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-brand-coral transition"
                                                    title="Hapus Acara">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                    @endif
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="p-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <i class="fa-regular fa-calendar-xmark text-slate-300 text-4xl"></i>
                                        <p class="text-slate-400 font-semibold text-sm">Belum ada acara</p>
                                        <p class="text-slate-400 text-xs">Belum ada acara yang dibuat pada kategori status ini.</p>
                                        <a href="{{ route('organisasi.events.create') }}"
                                           class="mt-2 inline-flex items-center gap-2 bg-brand-blue hover:bg-[#1a7fe8] text-white rounded-xl px-4 py-2.5 text-xs font-bold transition">
                                            <i class="fa-solid fa-plus"></i> Buat Acara Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($events->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $events->links() }}
                </div>
                @endif

>>>>>>> a9de101ddffbe198577d6f1e0dfd0a5d20421422
            </div>
            @endif

            {{-- Pintasan ke menu lain (mengikuti navigasi sidebar) --}}
            @php
                $shortcuts = [
                    ['Verifikasi pembayaran', 'Cek bukti bayar peserta acara berbayar.', route('organisasi.payments.index'), 'fa-receipt', 'bg-brand-blue text-white', isset($pendingPayments) ? $pendingPayments . ' menunggu' : null],
                    ['Presensi hari-H', 'Catat kehadiran peserta saat acara berlangsung.', route('organisasi.attendance.index'), 'fa-user-check', 'bg-brand-amber text-brand-navy', isset($todayAttendance) ? $todayAttendance . ' hadir hari ini' : null],
                    ['Rekap ulasan', 'Baca penilaian dan masukan dari peserta.', route('organisasi.reviews.index'), 'fa-star', 'bg-brand-coral text-brand-navy', isset($avgRating) ? 'Rata-rata ' . number_format($avgRating, 1) : null],
                    ['Profil organisasi', 'Perbarui nama, logo, dan kontak organisasi.', route('organisasi.profile'), 'fa-user', 'bg-brand-navy text-white', null],
                ];
            @endphp
            <section class="mt-10" aria-labelledby="kelola-lainnya">
                <h2 id="kelola-lainnya" class="font-display text-lg font-bold text-brand-navy mb-3">Kelola lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
                    @foreach($shortcuts as [$title, $desc, $url, $icon, $tone, $meta])
                    <a href="{{ $url }}" class="group flex flex-col gap-3 rounded-xl bg-white border border-slate-200/80 p-4 hover:border-brand-navy/40 transition">
                        <span class="w-9 h-9 rounded-lg flex items-center justify-center {{ $tone }}">
                            <i class="fa-solid {{ $icon }} text-sm"></i>
                        </span>
                        <span class="flex-1">
                            <span class="block font-display font-bold text-brand-navy text-[15px] leading-snug">{{ $title }}</span>
                            <span class="block text-[13px] text-slate-600 mt-1 leading-snug">{{ $desc }}</span>
                        </span>
                        <span class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">{{ $meta }}</span>
                            <span class="font-semibold text-brand-blue group-hover:underline">Buka</span>
                        </span>
                    </a>
                    @endforeach
                </div>
            </section>

            </div>
        </main>
    </div>

    @include('organisasi.partials.footer')

</body>
<<<<<<< HEAD

</html>
=======
</html>
>>>>>>> a9de101ddffbe198577d6f1e0dfd0a5d20421422
