<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $event->title }} - Univents</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            navy: '#14213D',
                            cyber: '#121E38',
                            blue: '#1E90FF',
                            coral: '#FF6B5B',
                            warm: '#F8F6F1',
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

<body class="bg-[#F8F6F1] text-slate-800 antialiased min-h-screen flex flex-col justify-between">
    @php $role = $role ?? 'mahasiswa'; @endphp

    @include('mahasiswa.partials.toast')

    @if($role === 'organisasi' || (Auth::check() && Auth::user()->role === 'organizer'))
        @include('organisasi.partials.header', ['title' => 'Pratinjau Acara'])
    @elseif(Auth::check() && Auth::user()->role === 'admin')
        @include('admin.partials.header', ['title' => 'Detail Acara'])
    @else
        @include('mahasiswa.partials.header', ['title' => 'Detail Acara'])
    @endif

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @if($role === 'organisasi' || (Auth::check() && Auth::user()->role === 'organizer'))
            @include('organisasi.partials.sidebar', ['active' => 'events'])
        @elseif(Auth::check() && Auth::user()->role === 'admin')
            @include('admin.partials.sidebar', ['active' => 'verification'])
        @elseif(Auth::check() && Auth::user()->role === 'student')
            @include('mahasiswa.partials.sidebar', ['active' => 'events'])
        @endif

        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 py-8">
            <div class="max-w-6xl mx-auto">
                @if (session('success'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-xl"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <a href="{{ route('tickets.index') }}"
                        class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-bold text-xs hover:bg-emerald-700 transition whitespace-nowrap">
                        Lihat E-Tiket Saya
                    </a>
                </div>
                @endif

                @if (session('info'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs sm:text-sm flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-info text-blue-600 text-xl"></i>
                        <div>{{ session('info') }}</div>
                    </div>
                    <a href="{{ route('tickets.index') }}"
                        class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-bold text-xs hover:bg-blue-700 transition whitespace-nowrap">
                        Lihat E-Tiket Saya
                    </a>
                </div>
                @endif

                @if (session('error'))
                <div
                    class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-xl"></i>
                    <div>{{ session('error') }}</div>
                </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <div class="lg:col-span-2 space-y-6">

                        <div class="relative rounded-3xl overflow-hidden shadow-lg bg-slate-900 border border-slate-200">
                            <img src="{{ $event->banner_url ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1000' }}"
                                alt="{{ $event->title }}" class="w-full h-80 sm:h-96 object-cover">
                            <span
                                class="absolute top-4 left-4 px-3.5 py-1.5 rounded-xl text-xs font-bold bg-[#14213D]/90 text-white backdrop-blur-md border border-white/20">
                                {{ $event->category->name }}
                            </span>
                        </div>

                        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#14213D] leading-snug">
                                {{ $event->title }}
                            </h1>

                            <div
                                class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="flex items-start gap-3">
                                    <span
                                        class="h-10 w-10 rounded-xl bg-[#1E90FF]/15 text-[#1E90FF] flex items-center justify-center shrink-0">
                                        <i class="fa-regular fa-clock text-base"></i>
                                    </span>
                                    <div>
                                        <h4 class="text-xs font-bold text-[#14213D]">Waktu Pelaksanaan</h4>
                                        <p class="text-xs text-slate-600 mt-0.5">
                                            {{ $event->start_date->translatedFormat('l, d F Y') }}
                                        </p>
                                        <p class="text-[11px] text-slate-400">
                                            {{ $event->start_date->format('H:i') }} - {{ $event->end_date->format('H:i') }}
                                            WIB
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span
                                        class="h-10 w-10 rounded-xl bg-[#FCCC6B]/20 text-[#8F6800] flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-location-dot text-base"></i>
                                    </span>
                                    <div>
                                        <h4 class="text-xs font-bold text-[#14213D]">Lokasi Kegiatan</h4>
                                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                            {{ $event->location }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8">
                                <h3 class="text-base font-bold text-[#14213D] mb-3">Tentang Kegiatan Ini</h3>
                                <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                    {{ $event->description }}
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="space-y-6">

                        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-24">

                            <div class="pb-4 border-b border-slate-100">
                                <span class="text-xs font-semibold text-slate-400">Status Pendaftaran</span>
                                <div class="flex items-center justify-between mt-1">
                                    <span
                                        class="text-xs font-bold px-2.5 py-1 rounded-full bg-green-50 text-green-700 border border-green-200">
                                        Dibuka untuk Mahasiswa
                                    </span>
                                    <span class="text-xs font-bold text-[#FF6B5B]">
                                        Sisa {{ $remainingQuota }} Kuota
                                    </span>
                                </div>
                            </div>

                            <div class="py-5 space-y-3">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Total Kuota</span>
                                    <span class="font-bold text-[#14213D]">{{ $event->quota }} Kursi</span>
                                </div>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Biaya Pendaftaran</span>
                                    @if($event->isPaid())
                                    <span class="font-extrabold text-brand-coral text-base">
                                        Rp {{ number_format($event->price, 0, ',', '.') }}
                                    </span>
                                    @else
                                    <span class="font-bold text-emerald-600 text-sm">GRATIS</span>
                                    @endif
                                </div>
                            </div>

                            @if($role === 'organisasi' || (Auth::check() && Auth::user()->role === 'organizer'))
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2.5">
                                <p class="text-xs text-slate-600">
                                    <i class="fa-solid fa-eye mr-1"></i>
                                    Ini pratinjau halaman acara. Tombol daftar dan simpan hanya tampil untuk mahasiswa.
                                </p>
                                @if($event->organization && $event->organization->user_id === Auth::id())
                                <a href="{{ route('organisasi.events.participants', $event->id) }}"
                                    class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-brand-navy text-white font-bold text-xs hover:bg-slate-800 transition">
                                    <i class="fa-solid fa-users"></i>
                                    <span>Lihat Daftar Peserta</span>
                                </a>
                                @else
                                <a href="{{ route('organisasi.dashboard') }}"
                                    class="inline-flex items-center justify-center gap-2 w-full py-2.5 px-4 rounded-xl bg-brand-navy text-white font-bold text-xs hover:bg-slate-800 transition">
                                    <i class="fa-solid fa-gauge-high"></i>
                                    <span>Kembali ke Dashboard Organisasi</span>
                                </a>
                                @endif
                            </div>
                            @elseif(Auth::check() && Auth::user()->role === 'admin')
                            <a href="{{ route('admin.events.show', $event->id) }}"
                                class="inline-flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl bg-brand-navy text-white font-bold text-xs hover:bg-slate-800 transition">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Buka Panel Verifikasi Admin</span>
                            </a>
                            @elseif(Auth::check() && Auth::user()->role === 'student')
                            @php
                            $userReg = $event->registrations->where('user_id', Auth::id())->where('status', '!=', 'cancelled')->first();
                            @endphp

                            @if($userReg)
                            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-2">
                                <div class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Anda Sudah Terdaftar</span>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    @if($event->isPaid())
                                    Status pembayaran Anda dapat dipantau di halaman invoice / status tagihan.
                                    @else
                                    Tiket gratis Anda sudah aktif.
                                    @endif
                                </p>
                                <div class="pt-1">
                                    @if($event->isPaid() && $userReg->payment)
                                    <a href="{{ route('payments.show', $userReg->payment->invoice_number) }}"
                                        class="inline-block w-full py-2.5 px-3 rounded-xl bg-brand-navy text-white font-bold text-xs hover:bg-slate-800 transition">
                                        Buka Invoice Tagihan
                                    </a>
                                    @else
                                    <a href="{{ route('tickets.index') }}"
                                        class="inline-block w-full py-2.5 px-3 rounded-xl bg-brand-navy text-white font-bold text-xs hover:bg-slate-800 transition">
                                        Lihat E-Tiket Saya
                                    </a>
                                    @endif
                                </div>
                            </div>
                            @elseif($event->end_date->isPast())
                            <button disabled
                                class="w-full py-3.5 px-4 rounded-xl bg-slate-300 text-slate-500 font-bold text-sm cursor-not-allowed">
                                Acara Sudah Selesai
                            </button>
                            @elseif ($remainingQuota > 0)
                            <form action="{{ route('events.register', $event->slug) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full py-3.5 px-4 rounded-xl bg-[#1E90FF] text-white font-bold text-sm hover:bg-[#187bcd] transition shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-ticket"></i>
                                    <span>{{ $event->isPaid() ? 'Daftar & Lanjut ke Pembayaran' : 'Daftar Kegiatan Ini (Gratis)' }}</span>
                                </button>
                            </form>
                            @else
                            <button disabled
                                class="w-full py-3.5 px-4 rounded-xl bg-slate-300 text-slate-500 font-bold text-sm cursor-not-allowed">
                                Kuota Penuh
                            </button>
                            @endif

                            <form action="{{ route('events.bookmark', $event->slug) }}" method="POST" class="mt-3" data-bookmark-form>
                                @csrf
                                <button type="submit" data-variant="detail"
                                    class="w-full py-2.5 px-4 rounded-xl border text-xs font-bold transition flex items-center justify-center gap-2
                                           {{ $isBookmarked ? 'bg-brand-coral/10 border-brand-coral text-brand-coral' : 'border-slate-300 text-slate-600 hover:border-brand-navy hover:text-brand-navy' }}">
                                    <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i>
                                    <span data-bookmark-label>{{ $isBookmarked ? 'Tersimpan' : 'Simpan Acara' }}</span>
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}"
                                class="w-full py-3.5 px-4 rounded-xl bg-[#14213D] text-white font-bold text-sm hover:bg-[#1E90FF] transition shadow-md flex items-center justify-center gap-2">
                                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                                <span>Masuk untuk Mendaftar</span>
                            </a>
                            @endif

                            <div class="mt-8 pt-6 border-t border-slate-100">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-3">
                                    Penyelenggara Acara
                                </span>

                                <div class="flex items-center gap-3">
                                    <img src="{{ $event->organization->logo ?? 'https://images.unsplash.com/photo-1599305445671-ac291c95aaa9?w=100' }}"
                                        alt="{{ $event->organization->name }}"
                                        class="h-12 w-12 rounded-2xl object-cover border border-slate-100">
                                    <div>
                                        <h4 class="text-xs font-bold text-[#14213D]">{{ $event->organization->name }}</h4>
                                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">
                                            {{ $event->organization->description }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </main>
    </div>

    @if($role === 'organisasi' || (Auth::check() && Auth::user()->role === 'organizer'))
        @include('organisasi.partials.footer')
    @elseif(Auth::check() && Auth::user()->role === 'admin')
        @include('admin.partials.footer')
    @else
        @include('mahasiswa.partials.footer')
    @endif

</body>

</html>
