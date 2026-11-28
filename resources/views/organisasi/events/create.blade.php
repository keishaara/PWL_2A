<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Acara Baru - Univents</title>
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

    @include('organisasi.partials.header', ['title' => 'Buat Acara Baru'])

    @php
        $input = 'w-full text-sm px-3 py-2.5 rounded-lg border border-slate-300 bg-white placeholder:text-slate-400 focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20 focus:outline-none transition';
        $label = 'block text-[13px] font-semibold text-brand-navy mb-1.5';
        $card  = 'bg-white rounded-xl border border-slate-200/80 p-5 space-y-4';
        $step  = 'w-6 h-6 rounded-md bg-brand-navy text-white text-xs font-bold flex items-center justify-center shrink-0';
    @endphp

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @include('organisasi.partials.sidebar', ['active' => 'create_event'])

        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 pt-10 pb-10">
            <div class="max-w-6xl mx-auto">

                <div class="mb-6">
                    <h1 class="font-display text-2xl font-extrabold tracking-tight text-brand-navy leading-none">Buat acara baru</h1>
                    <p class="text-sm text-slate-600 mt-2">Isi formulir di bawah. Pratinjau di katalog mahasiswa ada di sebelah kanan dan ikut berubah saat kamu mengetik.</p>
                </div>

                @if ($errors->any())
                <div class="mb-6 px-4 py-3 rounded-lg bg-brand-coral/10 border border-brand-coral/30 text-sm text-brand-navy">
                    <p class="font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-brand-coral"></i>
                        Mohon periksa kembali isian formulir:
                    </p>
                    <ul class="list-disc list-inside mt-1 space-y-0.5 text-[13px]">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('organisasi.events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                        <div class="xl:col-span-7 space-y-4">

                            <section class="{{ $card }}">
                                <div class="flex items-center gap-3">
                                    <span class="{{ $step }}">1</span>
                                    <div>
                                        <h2 class="font-display font-bold text-brand-navy leading-tight">Informasi utama</h2>
                                        <p class="text-xs text-slate-500">Nama, kategori, kuota, dan deskripsi acara.</p>
                                    </div>
                                </div>

                                <div>
                                    <label for="inputTitle" class="{{ $label }}">Judul acara <span class="text-brand-coral">*</span></label>
                                    <input type="text" name="title" id="inputTitle" value="{{ old('title') }}" required
                                        placeholder="Contoh: Seminar Nasional AI & Quantum Computing 2026"
                                        oninput="updatePreviewTitle(this.value)"
                                        class="{{ $input }}">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="inputCategory" class="{{ $label }}">Kategori <span class="text-brand-coral">*</span></label>
                                        <select name="category_id" id="inputCategory" required onchange="updatePreviewCategory(this)" class="{{ $input }}">
                                            <option value="">Pilih kategori</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}" data-name="{{ $category->name }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="inputQuota" class="{{ $label }}">Kuota peserta <span class="text-brand-coral">*</span></label>
                                        <div class="relative">
                                            <input type="number" name="quota" id="inputQuota" value="{{ old('quota', 100) }}" min="1" required
                                                oninput="updatePreviewQuota(this.value)"
                                                class="{{ $input }} pl-9">
                                            <i class="fa-solid fa-users absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="inputDescription" class="{{ $label }}">Deskripsi lengkap <span class="text-brand-coral">*</span></label>
                                    <textarea name="description" id="inputDescription" rows="4" required
                                        placeholder="Jelaskan tujuan acara, pembicara, syarat pendaftaran, dan benefit untuk peserta."
                                        class="{{ $input }} leading-relaxed">{{ old('description') }}</textarea>
                                </div>
                            </section>

                            <!-- jadwal dan tempat -->
                            <section class="{{ $card }}">
                                <div class="flex items-center gap-3">
                                    <span class="{{ $step }}">2</span>
                                    <div>
                                        <h2 class="font-display font-bold text-brand-navy leading-tight">Jadwal dan tempat</h2>
                                        <p class="text-xs text-slate-500">Tanggal serta lokasi kegiatan, offline maupun online.</p>
                                    </div>
                                </div>

                                <div>
                                    <label for="inputLocation" class="{{ $label }}">Lokasi / ruangan <span class="text-brand-coral">*</span></label>
                                    <div class="relative">
                                        <input type="text" name="location" id="inputLocation" value="{{ old('location') }}" required
                                            placeholder="Contoh: Auditorium Gedung Rektorat Lt. 3 / Zoom"
                                            oninput="updatePreviewLocation(this.value)"
                                            class="{{ $input }} pl-9">
                                        <i class="fa-solid fa-location-dot absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="inputStartDate" class="{{ $label }}">Waktu mulai <span class="text-brand-coral">*</span></label>
                                        <input type="datetime-local" name="start_date" id="inputStartDate" value="{{ old('start_date') }}" required
                                            onchange="updatePreviewDate(this.value)" class="{{ $input }}">
                                    </div>
                                    <div>
                                        <label for="inputEndDate" class="{{ $label }}">Waktu selesai <span class="text-brand-coral">*</span></label>
                                        <input type="datetime-local" name="end_date" id="inputEndDate" value="{{ old('end_date') }}" required class="{{ $input }}">
                                    </div>
                                </div>
                            </section>

                            <!-- poster -->
                            <section class="{{ $card }}">
                                <div class="flex items-center gap-3">
                                    <span class="{{ $step }}">3</span>
                                    <div>
                                        <h2 class="font-display font-bold text-brand-navy leading-tight">Poster acara <span class="text-brand-coral">*</span></h2>
                                        <p class="text-xs text-slate-500">Pilih gambar yang paling menarik untuk mahasiswa.</p>
                                    </div>
                                </div>

                                <div class="relative rounded-lg border-2 border-dashed border-slate-300 hover:border-brand-blue bg-brand-warm/60 p-6 text-center cursor-pointer transition">
                                    <input type="file" name="banner" id="bannerInput" required accept="image/png, image/jpeg, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="handleBannerChange(this)">

                                    <div id="bannerPlaceholder">
                                        <i class="fa-solid fa-cloud-arrow-up text-2xl text-brand-blue"></i>
                                        <p class="text-sm font-semibold text-brand-navy mt-2">Klik atau seret file poster ke sini</p>
                                        <p class="text-xs text-slate-500 mt-0.5">PNG, JPG, JPEG. Maksimal 3 MB.</p>
                                    </div>

                                    <div id="bannerPreviewBox" class="hidden">
                                        <img id="bannerImg" alt="Pratinjau poster" class="max-h-36 mx-auto rounded-lg border border-slate-200 object-cover mb-2">
                                        <p id="bannerName" class="text-sm font-semibold text-brand-navy truncate max-w-xs mx-auto"></p>
                                        <span class="text-xs text-brand-blue font-semibold mt-1 inline-block">Klik untuk mengganti poster</span>
                                    </div>
                                </div>
                            </section>

                            <!-- tiket dan pembayaran -->
                            <section class="{{ $card }}">
                                <div class="flex items-center gap-3">
                                    <span class="{{ $step }}">4</span>
                                    <div>
                                        <h2 class="font-display font-bold text-brand-navy leading-tight">Tiket dan pembayaran</h2>
                                        <p class="text-xs text-slate-500">Acara ini gratis atau berbayar (HTM)?</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <label id="cardFree" onclick="selectPricing(false)" class="p-3 rounded-lg border-2 cursor-pointer transition flex items-center gap-3">
                                        <input type="radio" name="is_paid" value="0" {{ old('is_paid', '0') == '0' ? 'checked' : '' }} class="hidden" id="radioFree">
                                        <span class="w-9 h-9 rounded-lg bg-brand-blue/10 text-brand-blue flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-gift"></i>
                                        </span>
                                        <span>
                                            <span class="block text-sm font-semibold text-brand-navy">Gratis</span>
                                            <span class="block text-xs text-slate-500">Tanpa biaya daftar</span>
                                        </span>
                                    </label>

                                    <label id="cardPaid" onclick="selectPricing(true)" class="p-3 rounded-lg border-2 cursor-pointer transition flex items-center gap-3">
                                        <input type="radio" name="is_paid" value="1" {{ old('is_paid') == '1' ? 'checked' : '' }} class="hidden" id="radioPaid">
                                        <span class="w-9 h-9 rounded-lg bg-brand-amber/50 text-brand-navy flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-ticket"></i>
                                        </span>
                                        <span>
                                            <span class="block text-sm font-semibold text-brand-navy">Berbayar</span>
                                            <span class="block text-xs text-slate-500">Perlu bukti bayar</span>
                                        </span>
                                    </label>
                                </div>

                                <div id="paidFields" class="{{ old('is_paid') == '1' ? '' : 'hidden' }} p-4 rounded-lg bg-brand-amber/15 border border-brand-amber/60 space-y-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="inputPrice" class="{{ $label }}">Harga tiket <span class="text-brand-coral">*</span></label>
                                            <div class="relative">
                                                <input type="number" name="price" id="inputPrice" value="{{ old('price', 25000) }}" min="0" placeholder="25000"
                                                    oninput="updatePreviewPrice(this.value)" class="{{ $input }} pl-10">
                                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-500">Rp</span>
                                            </div>
                                        </div>
                                        <div>
                                            <label for="inputBank" class="{{ $label }}">Bank / e-wallet <span class="text-brand-coral">*</span></label>
                                            <input type="text" name="bank_name" id="inputBank" value="{{ old('bank_name', 'Bank Mandiri') }}" placeholder="Contoh: BCA / Mandiri / Dana" class="{{ $input }}">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="inputAccount" class="{{ $label }}">Nomor rekening / HP <span class="text-brand-coral">*</span></label>
                                            <input type="text" name="bank_account_number" id="inputAccount" value="{{ old('bank_account_number') }}" placeholder="Contoh: 123-456-7890" class="{{ $input }}">
                                        </div>
                                        <div>
                                            <label for="inputHolder" class="{{ $label }}">Nama pemilik rekening <span class="text-brand-coral">*</span></label>
                                            <input type="text" name="bank_account_holder" id="inputHolder" value="{{ old('bank_account_holder') }}" placeholder="Contoh: BEM Fakultas Teknik" class="{{ $input }}">
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <div class="flex items-center justify-end gap-2 pt-2">
                                <a href="{{ route('organisasi.dashboard') }}" class="px-4 py-2.5 rounded-lg text-sm font-semibold text-slate-600 hover:bg-white transition">Batal</a>
                                <button type="submit" class="px-5 py-2.5 rounded-lg bg-brand-coral hover:bg-[#F0584A] text-white text-sm font-display font-bold transition flex items-center gap-2">
                                    <i class="fa-solid fa-paper-plane text-xs"></i>
                                    <span>Ajukan untuk diverifikasi</span>
                                </button>
                            </div>
                        </div>

                        <!-- pratinjau -->
                        <aside class="xl:col-span-5 xl:sticky xl:top-24">
                            <p class="font-display font-bold text-brand-navy mb-2">Pratinjau di katalog</p>
                            <div class="bg-white rounded-xl border border-slate-200/80 overflow-hidden">
                                <div class="relative aspect-[16/9] bg-brand-navy/5 flex items-center justify-center">
                                    <img id="livePreviewImg" alt="" class="hidden absolute inset-0 w-full h-full object-cover">
                                    <i id="livePreviewIcon" class="fa-regular fa-image text-3xl text-brand-navy/25"></i>
                                    <span id="livePrice" class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-md bg-white text-brand-navy">Gratis</span>
                                </div>
                                <div class="p-4 space-y-2">
                                    <span id="liveCategory" class="inline-block text-xs font-medium px-2 py-0.5 rounded bg-brand-blue/10 text-brand-navy">Kategori acara</span>
                                    <h3 id="liveTitle" class="font-display font-bold text-brand-navy text-lg leading-snug">Judul acara akan muncul di sini</h3>
                                    <div class="text-[13px] text-slate-600 space-y-1 pt-1">
                                        <p id="liveDate"><i class="fa-regular fa-calendar mr-1.5 text-brand-blue"></i> Tanggal belum diatur</p>
                                        <p id="liveLocation"><i class="fa-solid fa-location-dot mr-1.5 text-brand-blue"></i> Lokasi belum diatur</p>
                                        <p id="liveQuota"><i class="fa-solid fa-users mr-1.5 text-brand-blue"></i> 100 kuota</p>
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mt-2">Tampilan di katalog bisa sedikit berbeda, tergantung ukuran layar mahasiswa.</p>
                        </aside>

                    </div>
                </form>
            </div>
        </main>
    </div>

    @include('organisasi.partials.footer')

    <script>
        const el = (id) => document.getElementById(id);

        const CARD_ON = 'p-3 rounded-lg border-2 border-brand-blue bg-brand-blue/5 cursor-pointer transition flex items-center gap-3';
        const CARD_OFF = 'p-3 rounded-lg border-2 border-slate-200 hover:border-slate-300 cursor-pointer transition flex items-center gap-3';
        const BADGE = 'absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-md ';

        function updatePreviewTitle(val) {
            el('liveTitle').textContent = val.trim() ? val : 'Judul acara akan muncul di sini';
        }

        function updatePreviewCategory(sel) {
            const opt = sel.options[sel.selectedIndex];
            const name = opt ? opt.getAttribute('data-name') : '';
            el('liveCategory').textContent = name ? name : 'Kategori acara';
        }

        function updatePreviewQuota(val) {
            el('liveQuota').innerHTML = '<i class="fa-solid fa-users mr-1.5 text-brand-blue"></i> ' + (val ? val : '0') + ' kuota';
        }

        function updatePreviewLocation(val) {
            const text = val.trim() ? val : 'Lokasi belum diatur';
            el('liveLocation').innerHTML = '<i class="fa-solid fa-location-dot mr-1.5 text-brand-blue"></i> ';
            el('liveLocation').appendChild(document.createTextNode(text));
        }

        function updatePreviewDate(val) {
            if (!val) return;
            const d = new Date(val);
            const date = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            const time = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.');
            el('liveDate').innerHTML = '<i class="fa-regular fa-calendar mr-1.5 text-brand-blue"></i> ' + date + ', ' + time;
        }

        function updatePreviewPrice(val) {
            const badge = el('livePrice');
            const num = parseInt(val);
            if (!isNaN(num) && num > 0) {
                badge.textContent = 'Rp ' + num.toLocaleString('id-ID');
                badge.className = BADGE + 'bg-brand-amber text-brand-navy';
            } else {
                badge.textContent = 'Gratis';
                badge.className = BADGE + 'bg-white text-brand-navy';
            }
        }

        function selectPricing(isPaid) {
            el(isPaid ? 'radioPaid' : 'radioFree').checked = true;
            el('cardPaid').className = isPaid ? CARD_ON : CARD_OFF;
            el('cardFree').className = isPaid ? CARD_OFF : CARD_ON;
            el('paidFields').classList.toggle('hidden', !isPaid);
            updatePreviewPrice(isPaid ? el('inputPrice').value : 0);
        }

        function handleBannerChange(input) {
            if (!(input.files && input.files[0])) return;
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                el('bannerImg').src = e.target.result;
                el('bannerName').textContent = file.name;
                el('bannerPlaceholder').classList.add('hidden');
                el('bannerPreviewBox').classList.remove('hidden');

                el('livePreviewImg').src = e.target.result;
                el('livePreviewImg').classList.remove('hidden');
                el('livePreviewIcon').classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }

        // sinkronkan pratinjau dengan isian awal 
        document.addEventListener('DOMContentLoaded', function() {
            updatePreviewTitle(el('inputTitle').value);
            updatePreviewCategory(el('inputCategory'));
            updatePreviewQuota(el('inputQuota').value);
            updatePreviewLocation(el('inputLocation').value);
            updatePreviewDate(el('inputStartDate').value);
            selectPricing(el('radioPaid').checked);
        });
    </script>
</body>

</html>