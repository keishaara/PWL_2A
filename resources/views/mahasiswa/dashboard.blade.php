<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Univents</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            navy: '#14213D',
                            coral: '#FF6B5B',
                            blue: '#1E90FF',
                            cyber: '#121E38',
                            warmBg: '#F8F6F1',
                            amber: '#FCCC6B'
                        }
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F6F1;
        }
    </style>
</head>

<body class="bg-brand-warmBg text-brand-navy antialiased min-h-screen flex flex-col justify-between">

    @include('mahasiswa.partials.header', ['title' => 'Dashboard'])

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @include('mahasiswa.partials.sidebar', ['active' => 'dashboard'])

        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 py-8 space-y-5">
            <div class="max-w-6xl mx-auto space-y-5">

                <div class="bg-[#121E38] text-white rounded-3xl p-6 sm:p-8 relative overflow-hidden shadow-md border border-slate-700/40">
                    <div
                        class="absolute -top-16 -right-16 w-64 h-64 bg-[#1E90FF]/15 rounded-full blur-2xl pointer-events-none">
                    </div>
                    <div
                        class="absolute -bottom-16 -left-16 w-64 h-64 bg-brand-coral/15 rounded-full blur-2xl pointer-events-none">
                    </div>

                    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                        <div>
                            <!-- <span
                            class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-[#1E90FF] border border-white/15 mb-3">
                            🎓 Mahasiswa Aktif
                        </span> -->
                            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                                Selamat Datang, {{ Auth::user()->name }}! 👋
                            </h1>
                            <!-- <p class="text-slate-300 text-xs sm:text-sm mt-1.5 max-w-xl">
                            {{ Auth::user()->major ?? 'Program Studi Mahasiswa' }} &bull; NPM:
                            {{ Auth::user()->npm ?? '-' }}
                        </p> -->
                        </div>

                        <!-- <a href="{{ route('events.index') }}"
                        class="px-5 py-3 rounded-xl bg-brand-coral text-white text-xs sm:text-sm font-bold hover:bg-[#e04d59] transition shadow-lg shadow-brand-coral/30 inline-flex items-center justify-center gap-2 shrink-0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Jelajahi Acara</span>
                    </a> -->
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div
                        class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold text-slate-500">Acara Tersedia</span>
                            <h3 class="text-2xl font-black text-brand-navy mt-1">{{ $totalEvents }}</h3>
                            <span
                                class="text-[10px] font-bold text-[#1E90FF] bg-[#14213D] px-2 py-0.5 rounded-full mt-1 inline-block">Siap
                                Diikuti</span>
                        </div>
                        <div
                            class="w-12 h-12 rounded-2xl bg-[#1E90FF]/15 text-[#1E90FF] flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                    </div>

                    <div
                        class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold text-slate-500">Kategori Minat</span>
                            <h3 class="text-2xl font-black text-brand-navy mt-1">{{ $totalCategories }}</h3>
                            <span class="text-[10px] text-slate-400 mt-1 inline-block">Topik Kampus</span>
                        </div>
                        <div
                            class="w-12 h-12 rounded-2xl bg-brand-amber/30 text-brand-navy flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                    </div>

                    <div
                        class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between">
                        <div>
                            <span class="text-xs font-semibold text-slate-500">Kelengkapan Profil</span>
                            <h3 class="text-2xl font-black text-brand-navy mt-1">
                                {{ Auth::user()->npm && Auth::user()->major ? 'Lengkap' : 'Belum' }}
                            </h3>
                            <a href="{{ route('profile.show') }}"
                                class="text-[10px] font-bold text-brand-coral hover:underline mt-1 inline-block">
                                Perbarui Data &rarr;
                            </a>
                        </div>
                        <div
                            class="w-12 h-12 rounded-2xl bg-brand-coral/20 text-brand-coral flex items-center justify-center text-xl font-bold">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                    </div>
                </div>


                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200 shadow-sm space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-bold text-brand-navy">Rekomendasi Kegiatan Kampus</h2>
                            <p class="text-xs text-slate-500">Acara yang akan berlangsung dalam waktu dekat.</p>
                        </div>
                        <a href="{{ route('events.index') }}"
                            class="text-xs font-bold text-brand-coral hover:underline flex items-center gap-1">
                            <span>Lihat Semua</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        @forelse ($events as $event)
                        <div
                            class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden flex flex-col justify-between hover:border-[#1E90FF] transition duration-200 group shadow-sm">
                            <div>
                                <div class="relative h-36 w-full overflow-hidden bg-slate-100">
                                    <img src="{{ $event->banner_url ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=500' }}"
                                        alt="{{ $event->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <span
                                        class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-[#14213D]/90 text-white">
                                        {{ $event->category->name }}
                                    </span>
                                </div>
                                <div class="p-4 space-y-2">
                                    <span class="text-[11px] font-bold text-[#1E90FF] block">
                                        <i class="fa-regular fa-calendar mr-1"></i>
                                        {{ $event->start_date->translatedFormat('d M Y') }}
                                    </span>
                                    <h4 class="font-bold text-sm text-brand-navy line-clamp-2 leading-snug">
                                        {{ $event->title }}
                                    </h4>
                                    <p class="text-xs text-slate-500 line-clamp-1">
                                        <i class="fa-solid fa-location-dot mr-1"></i> {{ $event->location }}
                                    </p>
                                </div>
                            </div>
                            <div class="p-4 pt-0">
                                <a href="{{ route('events.show', $event->slug) }}"
                                    class="block text-center w-full py-2.5 rounded-xl text-xs font-bold bg-[#1E90FF] hover:bg-[#187bcd] text-white transition shadow-sm">
                                    Lihat Acara
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-3 text-center py-10 text-slate-400 text-xs">
                            Belum ada acara yang tersedia saat ini.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>
@include('mahasiswa.partials.footer')
</body>

</html>