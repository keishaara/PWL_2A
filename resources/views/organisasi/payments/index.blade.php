<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Pembayaran - Penyelenggara Univents</title>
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

    @include('organisasi.partials.header', ['title' => 'Verifikasi Pembayaran'])

    @php
        $field = 'px-3 py-2 rounded-lg border border-slate-300 bg-white text-[13px] text-slate-700 placeholder:text-slate-400 focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 focus:outline-none transition';
        $tabs = [
            ['Semua', null, null],
            ['Perlu verifikasi', 'waiting_verification', $stats['waiting_count']],
            ['Lunas', 'paid', $stats['paid_count']],
            ['Belum bayar', 'pending', $stats['pending_count'] ?? 0],
            ['Ditolak', 'rejected', $stats['rejected_count']],
        ];
        $btnConfirm = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-brand-blue hover:bg-[#1A7FE0] text-white text-xs font-semibold transition';
        $btnReject  = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-300 text-brand-navy hover:border-brand-coral hover:text-brand-coral text-xs font-semibold transition';
    @endphp

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @include('organisasi.partials.sidebar', ['active' => 'payments'])

        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 pt-10 pb-10">
            <div class="max-w-6xl mx-auto">

                <!-- judul -->
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
                    <div>
                        <h1 class="font-display text-2xl font-extrabold tracking-tight text-brand-navy leading-none">Verifikasi pembayaran</h1>
                        <p class="text-sm text-slate-600 mt-2">Periksa bukti transfer mahasiswa dan unduh rekap keuangan kegiatanmu.</p>
                    </div>
                    <a href="{{ route('organisasi.payments.export', request()->only('event_id')) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-white border border-slate-300 hover:border-brand-navy text-brand-navy text-sm font-semibold transition">
                        <i class="fa-solid fa-file-excel text-xs"></i>
                        <span>Ekspor Excel</span>
                    </a>
                </div>

                <!-- notif -->
                @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-white border border-slate-200 text-sm text-slate-700 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-brand-blue"></i><span>{{ session('success') }}</span>
                </div>
                @endif
                @if(session('info'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-white border border-slate-200 text-sm text-slate-700 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-brand-blue"></i><span>{{ session('info') }}</span>
                </div>
                @endif
                @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded-lg bg-brand-coral/10 border border-brand-coral/30 text-sm text-brand-navy space-y-1">
                    @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-2"><i class="fa-solid fa-circle-exclamation text-brand-coral"></i><span>{{ $error }}</span></div>
                    @endforeach
                </div>
                @endif

                <!-- Ringkasan -->
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-3 mb-6">
                    <div class="lg:col-span-2 rounded-xl bg-brand-cyber text-white p-4 flex flex-col justify-between gap-4">
                        <p class="text-xs text-white/60">Uang masuk (lunas)</p>
                        <p class="font-display text-3xl font-extrabold leading-none text-brand-amber">Rp {{ number_format($stats['total_income'], 0, ',', '.') }}</p>
                        <p class="text-xs text-white/60">{{ $stats['paid_count'] }} transaksi, tiket sudah terbit</p>
                    </div>

                    <div class="lg:col-span-3 rounded-xl bg-white border border-slate-200/80 p-4 flex flex-col justify-between gap-4">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs text-slate-500">Perlu verifikasi</p>
                                <p class="font-display text-3xl font-extrabold leading-none text-brand-navy mt-1">{{ $stats['waiting_count'] }}</p>
                                <p class="text-[13px] text-slate-600 mt-2">
                                    {{ $stats['waiting_count'] > 0 ? 'bukti transfer menunggu kamu periksa.' : 'Tidak ada antrean. Semua bukti sudah diperiksa.' }}
                                </p>
                            </div>
                            @if($stats['waiting_count'] > 0)
                            <a href="{{ route('organisasi.payments.index', array_merge(request()->except('page'), ['status' => 'waiting_verification'])) }}" class="shrink-0 px-3 py-1.5 rounded-lg bg-brand-amber text-brand-navy text-[13px] font-semibold hover:brightness-95 transition">Periksa sekarang</a>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 border-t border-slate-100 pt-3">
                            {{ $stats['paid_count'] }} lunas · {{ $stats['pending_count'] ?? 0 }} belum bayar · {{ $stats['rejected_count'] }} ditolak
                        </p>
                    </div>
                </div>

                <!-- Filter -->
                <form action="{{ route('organisasi.payments.index') }}" method="GET" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 mb-4">
                    <nav class="flex items-center gap-1.5 overflow-x-auto" aria-label="Filter status pembayaran">
                        @foreach($tabs as [$tabLabel, $tabStatus, $tabCount])
                        @php
                            $isActive = $tabStatus === null ? !request('status') : request('status') === $tabStatus;
                            $href = $tabStatus === null
                                ? route('organisasi.payments.index', request()->except('status', 'page'))
                                : route('organisasi.payments.index', array_merge(request()->except('page'), ['status' => $tabStatus]));
                        @endphp
                        <a href="{{ $href }}" class="px-3 py-1 rounded-full text-[13px] font-medium whitespace-nowrap transition {{ $isActive ? 'bg-brand-navy text-white' : 'text-slate-600 hover:bg-white' }}">
                            {{ $tabLabel }}
                            @if($tabCount !== null)<span class="{{ $isActive ? 'text-white/60' : 'text-slate-400' }}">{{ $tabCount }}</span>@endif
                        </a>
                        @endforeach
                    </nav>

                    <div class="flex items-center gap-2">
                        @if($myEvents->count() > 0)
                        <select name="event_id" onchange="this.form.submit()" class="{{ $field }} max-w-[11rem]" aria-label="Filter acara">
                            <option value="">Semua acara saya</option>
                            @foreach ($myEvents as $ev)
                            <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ Str::limit($ev->title, 28) }}</option>
                            @endforeach
                        </select>
                        @endif
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice atau nama" class="{{ $field }} pl-8 w-44 md:w-52">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        </div>
                        <button type="submit" class="px-3 py-2 rounded-lg bg-brand-navy text-white text-[13px] font-semibold hover:bg-brand-cyber transition">Cari</button>
                    </div>
                </form>

                <!-- Daftar pembayaran -->
                <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
                    <div class="hidden md:grid grid-cols-12 gap-4 px-4 py-2.5 bg-brand-warm/60 border-b border-slate-200/80 text-xs font-semibold text-slate-500">
                        <div class="col-span-3">Invoice dan acara</div>
                        <div class="col-span-2">Mahasiswa</div>
                        <div class="col-span-2">Nominal</div>
                        <div class="col-span-2">Status</div>
                        <div class="col-span-3 text-right">Aksi</div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse($payments as $p)
                        @php
                            $canReview = $p->status === 'waiting_verification' || ($p->status === 'pending' && $p->payment_proof);
                            $dot = match ($p->status) {
                                'waiting_verification' => 'bg-brand-amber',
                                'rejected' => 'bg-brand-coral',
                                'pending' => 'bg-slate-300',
                                default => 'bg-brand-blue',
                            };
                            $proofUrl = null;
                            if ($p->payment_proof) {
                                $proofUrl = \Illuminate\Support\Str::startsWith($p->payment_proof, ['http://', 'https://'])
                                    ? $p->payment_proof
                                    : asset('storage/' . $p->payment_proof);
                            }
                        @endphp
                        <div class="px-4 py-3.5 space-y-2 md:space-y-0 md:grid md:grid-cols-12 md:gap-4 md:items-center">

                            <div class="md:col-span-3 min-w-0">
                                <p class="font-display font-bold text-brand-navy text-sm">{{ $p->invoice_number }}</p>
                                <p class="text-[13px] text-slate-600 truncate">{{ $p->event->title ?? '-' }}</p>
                                <p class="text-xs text-slate-400">{{ $p->created_at->format('d M Y, H.i') }}</p>
                            </div>

                            <div class="md:col-span-2 min-w-0">
                                <p class="text-[13px] font-semibold text-brand-navy truncate">{{ $p->user->name ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $p->user->npm ?? 'NPM belum diisi' }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $p->user->email ?? '-' }}</p>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-[13px] font-semibold text-brand-navy">Rp {{ number_format($p->amount, 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-500">{{ $p->bank_name ?? '-' }}</p>
                            </div>

                            <div class="md:col-span-2 min-w-0">
                                <p class="flex items-center gap-2 text-[13px] text-slate-700">
                                    <span class="w-2 h-2 rounded-full shrink-0 {{ $dot }}"></span>{{ $p->status_label }}
                                </p>
                                @if($p->rejection_reason)
                                <p class="text-xs text-slate-500 mt-0.5 truncate" title="{{ $p->rejection_reason }}">{{ $p->rejection_reason }}</p>
                                @endif
                            </div>

                            <div class="md:col-span-3 flex flex-wrap items-center md:justify-end gap-2">
                                @if($proofUrl)
                                <button type="button"
                                    data-url="{{ $proofUrl }}" data-invoice="{{ $p->invoice_number }}"
                                    data-name="{{ $p->user->name ?? '-' }}" data-amount="{{ number_format($p->amount, 0, ',', '.') }}"
                                    onclick="openProofModal(this)"
                                    class="inline-flex items-center gap-1.5 px-1 py-1.5 text-xs font-semibold text-brand-blue hover:underline">
                                    <i class="fa-regular fa-image"></i> Lihat bukti
                                </button>
                                @endif

                                @if($canReview)
                                <form action="{{ route('organisasi.payments.confirm', $p->id) }}" method="POST" data-invoice="{{ $p->invoice_number }}" onsubmit="return confirmPaid(this)">
                                    @csrf
                                    <button type="submit" class="{{ $btnConfirm }}"><i class="fa-solid fa-check"></i> Konfirmasi lunas</button>
                                </form>
                                <button type="button"
                                    data-action="{{ route('organisasi.payments.reject', $p->id) }}" data-invoice="{{ $p->invoice_number }}" data-reason=""
                                    onclick="openRejectModal(this)" class="{{ $btnReject }}">Tolak</button>
                                @elseif($p->status === 'pending')
                                <span class="text-xs text-slate-400" title="Mahasiswa belum mengunggah bukti transfer">Belum ada bukti</span>
                                @elseif($p->status === 'rejected')
                                <button type="button"
                                    data-action="{{ route('organisasi.payments.reject', $p->id) }}" data-invoice="{{ $p->invoice_number }}" data-reason="{{ $p->rejection_reason }}"
                                    onclick="openRejectModal(this)" class="text-xs font-semibold text-slate-500 hover:text-brand-navy hover:underline px-1 py-1.5">Ubah alasan</button>
                                @else
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-navy"><i class="fa-solid fa-circle-check text-brand-blue"></i> Terverifikasi</span>
                                @endif
                            </div>
                        </div>
                        @empty
                        <div class="py-14 text-center">
                            <p class="font-display font-bold text-brand-navy">Belum ada transaksi di sini</p>
                            <p class="text-sm text-slate-500 mt-1">Pembayaran dari mahasiswa yang mendaftar di acaramu akan muncul di sini.</p>
                        </div>
                        @endforelse
                    </div>

                    @if($payments->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $payments->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </main>
    </div>

    @include('organisasi.partials.footer')

    <!-- Modal bukti transfer -->
    <div id="proofModal" class="fixed inset-0 z-50 bg-brand-cyber/60 backdrop-blur-sm hidden items-center justify-center p-4" onclick="if (event.target === this) closeProofModal()">
        <div class="bg-white rounded-xl max-w-lg w-full overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h3 class="font-display font-bold text-brand-navy">Bukti transfer</h3>
                    <p id="proofSubtitle" class="text-xs text-slate-500 mt-0.5 truncate"></p>
                </div>
                <button type="button" onclick="closeProofModal()" aria-label="Tutup" class="text-slate-400 hover:text-brand-navy p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <div class="p-5 bg-brand-warm flex items-center justify-center max-h-[65vh] overflow-auto">
                <img id="proofImage" alt="Bukti transfer" class="max-w-full h-auto rounded-lg border border-slate-200 object-contain">
            </div>
            <div class="px-5 py-3 border-t border-slate-100 flex justify-between items-center">
                <a id="proofDownloadLink" href="#" target="_blank" rel="noopener" class="text-[13px] font-semibold text-brand-blue hover:underline flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i> Buka ukuran penuh
                </a>
                <button type="button" onclick="closeProofModal()" class="px-4 py-2 rounded-lg border border-slate-300 hover:border-brand-navy text-brand-navy text-[13px] font-semibold transition">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal tolak pembayaran -->
    <div id="rejectModal" class="fixed inset-0 z-50 bg-brand-cyber/60 backdrop-blur-sm hidden items-center justify-center p-4" onclick="if (event.target === this) closeRejectModal()">
        <div class="bg-white rounded-xl max-w-md w-full overflow-hidden">
            <form id="rejectForm" method="POST" action="">
                @csrf
                <div class="px-5 py-4 border-b border-slate-100 flex items-start justify-between gap-4">
                    <div>
                        <h3 class="font-display font-bold text-brand-navy">Tolak pembayaran</h3>
                        <p id="rejectSubtitle" class="text-xs text-slate-500 mt-0.5"></p>
                    </div>
                    <button type="button" onclick="closeRejectModal()" aria-label="Tutup" class="text-slate-400 hover:text-brand-navy p-1"><i class="fa-solid fa-xmark text-lg"></i></button>
                </div>
                <div class="p-5 space-y-3">
                    <p class="text-[13px] text-slate-600">Tulis alasannya supaya mahasiswa tahu apa yang harus diperbaiki sebelum mengunggah ulang bukti transfer.</p>
                    <div>
                        <label for="rejectReason" class="block text-[13px] font-semibold text-brand-navy mb-1.5">Alasan penolakan <span class="text-brand-coral">*</span></label>
                        <textarea id="rejectReason" name="rejection_reason" rows="3" required
                            placeholder="Contoh: Nominal transfer kurang, foto bukti buram, atau rekening pengirim tidak sesuai."
                            class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-700 placeholder:text-slate-400 focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 focus:outline-none transition"></textarea>
                    </div>
                </div>
                <div class="px-5 py-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-lg text-[13px] font-semibold text-slate-600 hover:bg-brand-warm transition">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-brand-coral hover:bg-[#F0584A] text-white text-[13px] font-semibold transition">Kirim penolakan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const showModal = (id) => { const m = document.getElementById(id); m.classList.remove('hidden'); m.classList.add('flex'); };
        const hideModal = (id) => { const m = document.getElementById(id); m.classList.add('hidden'); m.classList.remove('flex'); };

        function openProofModal(btn) {
            const d = btn.dataset;
            document.getElementById('proofImage').src = d.url;
            document.getElementById('proofDownloadLink').href = d.url;
            document.getElementById('proofSubtitle').textContent = 'Invoice ' + d.invoice + ' · ' + d.name + ' · Rp ' + d.amount;
            showModal('proofModal');
        }
        function closeProofModal() { hideModal('proofModal'); }

        function openRejectModal(btn) {
            document.getElementById('rejectForm').action = btn.dataset.action;
            document.getElementById('rejectSubtitle').textContent = 'Invoice ' + btn.dataset.invoice;
            document.getElementById('rejectReason').value = btn.dataset.reason || '';
            showModal('rejectModal');
        }
        function closeRejectModal() { hideModal('rejectModal'); }

        function confirmPaid(form) {
            return confirm('Konfirmasi lunas untuk invoice ' + form.dataset.invoice + '? E-ticket akan otomatis terbit untuk mahasiswa.');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') { closeProofModal(); closeRejectModal(); }
        });
    </script>
</body>

</html>