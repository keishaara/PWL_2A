<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Acara - Univents</title>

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

    @include('mahasiswa.partials.toast')
    @include('mahasiswa.partials.header', ['title' => 'Katalog Acara'])

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @if(Auth::check() && Auth::user()->role === 'student')
        @include('mahasiswa.partials.sidebar', ['active' => 'events'])
        @endif
        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 py-8">
            <div class="max-w-6xl mx-auto space-y-6">

                {{-- Search Bar Modern & Rapi --}}
                <form action="{{ route('events.index') }}" method="GET" class="relative w-full">
                    @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="relative flex items-center">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-magnifying-glass text-sm"></i>
                        </div>
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari nama acara, topik, atau lokasi kampus..."
                            class="w-full pl-11 pr-24 py-3.5 rounded-2xl bg-white border border-slate-200/90 text-sm text-brand-navy placeholder:text-slate-400 font-medium focus:outline-none focus:border-brand-blue focus:ring-4 focus:ring-brand-blue/10 shadow-sm transition">
                        <button type="submit"
                            class="absolute right-2 px-4 py-2 rounded-xl bg-brand-navy hover:bg-[#121E38] text-white text-xs font-bold transition shadow-sm">
                            Cari
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-2 text-xs font-bold">
                    <a href="{{ route('events.index', array_filter(['category' => request('category'), 'q' => request('q')]) + ['tab' => 'upcoming']) }}"
                        class="px-4 py-2 rounded-xl border transition {{ $tab === 'upcoming' ? 'bg-brand-blue text-white border-brand-blue' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-blue' }}">
                        <i class="fa-regular fa-calendar mr-1"></i> Akan Datang
                    </a>
                    <a href="{{ route('events.index', array_filter(['category' => request('category'), 'q' => request('q')]) + ['tab' => 'past']) }}"
                        class="px-4 py-2 rounded-xl border transition {{ $tab === 'past' ? 'bg-brand-blue text-white border-brand-blue' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-blue' }}">
                        <i class="fa-solid fa-clock-rotate-left mr-1"></i> Riwayat Acara
                    </a>
                </div>

                <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs font-semibold scrollbar-none">
                    <a href="{{ route('events.index', array_filter(['q' => request('q')]) + ['tab' => $tab]) }}"
                        class="px-4 py-2 rounded-full border transition whitespace-nowrap {{ !request('category') ? 'bg-brand-navy text-white border-brand-navy' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-navy' }}">
                        Semua Acara
                    </a>

                    @foreach ($categories as $cat)
                    <a href="{{ route('events.index', array_filter(['category' => $cat->slug, 'q' => request('q')]) + ['tab' => $tab]) }}"
                        class="px-4 py-2 rounded-full border transition whitespace-nowrap {{ request('category') == $cat->slug ? 'bg-brand-navy text-white border-brand-navy' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-navy' }}">
                        {{ $cat->name }}
                    </a>
                    @endforeach
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-brand-navy">Daftar Kegiatan Tersedia</h2>
                        <p class="text-xs text-slate-500">Menampilkan {{ $events->total() }} {{ $tab === 'past' ? 'acara yang sudah selesai' : 'acara aktif' }}</p>
                    </div>

                    @if(request('q') || request('category'))
                    <a href="{{ route('events.index') }}" class="text-xs text-brand-coral font-bold hover:underline">
                        <i class="fa-solid fa-rotate-left mr-1"></i> Reset Filter
                    </a>
                    @endif
                </div>

                @if ($events->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($events as $event)
                    <div
                        class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg hover:border-brand-blue transition duration-300 overflow-hidden flex flex-col justify-between group">

                        <div>
                            <div class="relative h-40 w-full overflow-hidden bg-slate-100">
                                <img src="{{ $event->banner_url ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600' }}"
                                    alt="{{ $event->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <span
                                    class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-brand-navy/90 text-white backdrop-blur-sm">
                                    {{ $event->category->name }}
                                </span>

                                @if(Auth::check() && Auth::user()->role === 'student')
                                <form action="{{ route('events.bookmark', $event->slug) }}" method="POST"
                                    class="absolute top-2.5 right-2.5" data-bookmark-form>
                                    @csrf
                                    <button type="submit" data-variant="card"
                                        title="{{ in_array($event->id, $bookmarkedIds) ? 'Hapus dari tersimpan' : 'Simpan acara' }}"
                                        class="h-8 w-8 rounded-full bg-white/95 shadow-sm flex items-center justify-center text-sm hover:scale-110 transition {{ in_array($event->id, $bookmarkedIds) ? 'text-brand-coral' : 'text-slate-400 hover:text-brand-coral' }}">
                                        <i
                                            class="{{ in_array($event->id, $bookmarkedIds) ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                                    </button>
                                </form>
                                @endif

                                <span
                                    class="absolute bottom-2.5 right-2.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white/95 shadow-sm {{ $event->isPaid() ? 'text-brand-coral' : 'text-emerald-600' }}">
                                    @if($event->isPaid())
                                    Rp {{ number_format($event->price, 0, ',', '.') }}
                                    @else
                                    GRATIS
                                    @endif
                                </span>
                            </div>

                            <div class="p-4 space-y-2">
                                <div class="flex items-center gap-1.5 text-[11px] text-brand-blue font-bold">
                                    <i class="fa-regular fa-calendar"></i>
                                    <span>{{ $event->start_date->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>

                                <h3
                                    class="text-sm font-bold text-brand-navy line-clamp-2 leading-snug group-hover:text-brand-coral transition">
                                    <a href="{{ route('events.show', $event->slug) }}">
                                        {{ $event->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $event->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-4 pt-0">
                            <div class="border-t border-slate-100 pt-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="h-6 w-6 rounded-full bg-brand-navy text-white text-[10px] flex items-center justify-center font-bold">
                                        {{ substr($event->organization->name, 0, 1) }}
                                    </span>
                                    <span class="text-xs text-slate-600 font-medium truncate max-w-[120px]">
                                        {{ $event->organization->name }}
                                    </span>
                                </div>

                                <a href="{{ route('events.show', $event->slug) }}"
                                    class="px-3.5 py-1.5 rounded-lg bg-brand-blue hover:bg-[#187bcd] text-white text-xs font-bold transition shadow-sm">
                                    Daftar Kegiatan
                                </a>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $events->links() }}
                </div>
                @else

                <div class="text-center py-14 bg-white rounded-2xl border border-dashed border-slate-300">
                    <div
                        class="h-14 w-14 mx-auto mb-4 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-xl">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Acara Tidak Ditemukan</h3>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">
                        Coba gunakan kata kunci lain atau ubah pilihan kategori.
                    </p>
                    <a href="{{ route('events.index') }}"
                        class="inline-block mt-3 text-xs font-bold text-brand-coral hover:underline">
                        Lihat Semua Acara
                    </a>
                </div>
                @endif
            </div>
        </main>
    </div>

    @include('mahasiswa.partials.footer')

</body>

</html>