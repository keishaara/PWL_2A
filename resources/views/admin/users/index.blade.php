<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Admin Univents</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            navy: '#14213D',
                            coral: '#FF6B5B',
                            blue: '#1E90FF',
                            warmBg: '#F8F6F1',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-brand-warmBg text-brand-navy antialiased min-h-screen flex flex-col justify-between">

    @include('admin.partials.header')

    <div class="w-full flex-grow flex flex-col md:flex-row [&+footer]:mt-0">

        @include('admin.partials.sidebar', ['active' => 'users'])

        <main class="flex-1 min-w-0 px-4 sm:px-6 lg:px-10 py-8">
            <div class="max-w-6xl mx-auto space-y-6">

                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-brand-navy">Kelola Akun Pengguna</h1>
                        <p class="text-xs text-slate-500 mt-1">Tambah, ubah, atau hapus akun Mahasiswa, Organisasi, dan Administrator.</p>
                    </div>
                    <button type="button" onclick="openUserModal('create')" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-brand-navy hover:bg-slate-800 text-white transition shadow-sm shrink-0">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Tambah Akun</span>
                    </button>
                </div>

                @if(session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if($errors->has('delete'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-start gap-2">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-base mt-0.5"></i>
                    <span>{{ $errors->first('delete') }}</span>
                </div>
                @endif

                {{-- Ringkasan jumlah akun --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
                        <div class="w-11 h-11 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-users text-base"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Total Akun</span>
                            <span class="text-2xl font-extrabold text-brand-navy">{{ $stats['total'] }}</span>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-blue-100 shadow-sm flex items-center gap-4">
                        <div class="w-11 h-11 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-graduate text-base"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Mahasiswa</span>
                            <span class="text-2xl font-extrabold text-blue-600">{{ $stats['student'] }}</span>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-emerald-100 shadow-sm flex items-center gap-4">
                        <div class="w-11 h-11 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-building-columns text-base"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Organisasi</span>
                            <span class="text-2xl font-extrabold text-emerald-600">{{ $stats['organizer'] }}</span>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-2xl border border-amber-100 shadow-sm flex items-center gap-4">
                        <div class="w-11 h-11 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-shield text-base"></i>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-500 block">Admin</span>
                            <span class="text-2xl font-extrabold text-amber-600">{{ $stats['admin'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- Filter role & pencarian --}}
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="relative flex-1 min-w-0">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau NPM..."
                            class="w-full text-xs rounded-xl border border-slate-200 bg-white pl-9 pr-3 py-3 focus:outline-none focus:border-brand-navy focus:ring-1 focus:ring-brand-navy">
                    </div>
                    <select name="role" class="text-xs rounded-xl border border-slate-200 bg-white px-3.5 py-3 focus:outline-none focus:border-brand-navy">
                        <option value="">Semua Role</option>
                        <option value="student" {{ request('role') === 'student' ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="organizer" {{ request('role') === 'organizer' ? 'selected' : '' }}>Organisasi</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="px-6 py-3 rounded-xl text-xs font-bold bg-brand-navy text-white hover:bg-slate-800 transition">Cari</button>
                        @if(request('q') || request('role'))
                        <a href="{{ route('admin.users.index') }}" class="px-3 py-3 text-xs font-semibold text-slate-500 hover:text-brand-coral transition">Reset</a>
                        @endif
                    </div>
                </form>

                {{-- Tabel pengguna --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[750px] text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-400 font-bold uppercase tracking-wider text-[11px]">
                                    <th class="px-5 py-4">Pengguna</th>
                                    <th class="px-5 py-4">Role</th>
                                    <th class="px-5 py-4">Detail (NPM / Organisasi)</th>
                                    <th class="px-5 py-4">No. WA</th>
                                    <th class="px-5 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($users as $u)
                                @php
                                $roleBadge = match ($u->role) {
                                'admin' => ['Admin', 'bg-amber-50 text-amber-700 border-amber-200'],
                                'organizer' => ['Organisasi', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                default => ['Mahasiswa', 'bg-blue-50 text-blue-700 border-blue-200'],
                                };
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-brand-navy text-sm">
                                            {{ $u->name }}
                                            @if($u->id === auth()->id())
                                            <span class="ml-1 text-[10px] font-semibold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">Anda</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500">{{ $u->email }}</div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $roleBadge[1] }}">
                                            {{ $roleBadge[0] }}
                                            @if($u->is_active)
                                            <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Aktif</span>
                                            @else
                                            <span class="ml-1 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Nonaktif</span>
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        @if($u->role === 'student')
                                        <div>NPM: <span class="font-semibold text-brand-navy">{{ $u->npm ?? '-' }}</span></div>
                                        <div class="text-[11px] text-slate-400">{{ $u->major ?? '-' }}</div>
                                        @elseif($u->role === 'organizer')
                                        <span class="font-semibold text-brand-navy">{{ $u->organization->name ?? $u->name }}</span>
                                        @else
                                        <span class="text-slate-400">Administrator Sistem</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">{{ $u->phone ?? '-' }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <button type="button"
                                                data-id="{{ $u->id }}"
                                                data-name="{{ $u->name }}"
                                                data-email="{{ $u->email }}"
                                                data-role="{{ $u->role }}"
                                                data-npm="{{ $u->npm ?? '' }}"
                                                data-major="{{ $u->major ?? '' }}"
                                                data-phone="{{ $u->phone ?? '' }}"
                                                onclick="openUserModal('edit', this.dataset)"
                                                class="px-3 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-bold transition inline-flex items-center gap-1.5">
                                                <i class="fa-solid fa-pen"></i>
                                                <span>Edit</span>
                                            </button>

                                            <form action="{{ route('admin.users.toggle-status', $u->id) }}" method="POST"
                                                onsubmit="return confirm('{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan kembali' }} akun {{ addslashes($u->name) }}?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-2 rounded-lg {{ $u->is_active ? 'bg-slate-600 hover:bg-slate-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white text-[11px] font-bold transition inline-flex items-center gap-1.5">
                                                    <i class="fa-solid {{ $u->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                                    <span>{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                                </button>
                                            </form>

                                            @if($u->id !== auth()->id())
                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus akun {{ addslashes($u->name) }}? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-2 rounded-lg bg-rose-500 hover:bg-rose-600 text-white text-[11px] font-bold transition inline-flex items-center gap-1.5">
                                                    <i class="fa-solid fa-trash"></i>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center text-slate-400">
                                        <i class="fa-regular fa-user text-3xl mb-2 block"></i>
                                        Tidak ada akun yang cocok dengan filter pencarian.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100">
                        {{ $users->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    {{-- Modal Tambah / Edit Akun --}}
    <div id="userModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 max-h-[90vh] overflow-y-auto">
            <h3 id="userModalTitle" class="text-base font-extrabold text-brand-navy mb-4">Tambah Akun</h3>

            @if($errors->any() && !$errors->has('delete'))
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                {{ $errors->first() }}
            </div>
            @endif

            <form id="userForm" method="POST" action="{{ route('admin.users.store') }}" class="space-y-3.5">
                @csrf
                <input type="hidden" name="_method" id="userMethod" value="PUT" disabled>
                <input type="hidden" name="_mode" id="userMode" value="create">
                <input type="hidden" name="_id" id="userId" value="">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap / Organisasi <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="userName" value="{{ old('name') }}" required
                        class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-brand-navy">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="userEmail" value="{{ old('email') }}" required
                        class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-brand-navy">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Role <span class="text-rose-500">*</span></label>
                    <select name="role" id="userRole" onchange="toggleStudentFields()" required
                        class="w-full text-xs rounded-xl border border-slate-200 p-3 bg-white focus:outline-none focus:border-brand-navy">
                        <option value="student">Mahasiswa</option>
                        <option value="organizer">Organisasi</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        Password <span id="passwordReqStar" class="text-rose-500">*</span>
                    </label>
                    <input type="password" name="password" id="userPassword" minlength="8" placeholder="Minimal 8 karakter"
                        class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-brand-navy">
                    <span id="passwordHint" class="text-[10px] text-slate-400 mt-1 hidden block">Kosongkan jika tidak ingin mengganti password.</span>
                </div>

                <div id="studentFields" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NPM</label>
                        <input type="text" name="npm" id="userNpm" value="{{ old('npm') }}"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-brand-navy">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Program Studi</label>
                        <input type="text" name="major" id="userMajor" value="{{ old('major') }}"
                            class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-brand-navy">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. WhatsApp</label>
                    <input type="text" name="phone" id="userPhone" value="{{ old('phone') }}" placeholder="081234567890"
                        class="w-full text-xs rounded-xl border border-slate-200 p-3 focus:outline-none focus:border-brand-navy">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeUserModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-navy hover:bg-slate-800 text-white transition shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const storeUrl = @json(route('admin.users.store'));
        const updateUrl = @json(url('/admin/users')) + '/';

        function toggleStudentFields() {
            const isStudent = document.getElementById('userRole').value === 'student';
            document.getElementById('studentFields').classList.toggle('hidden', !isStudent);
        }

        function openUserModal(mode, data = {}) {
            const form = document.getElementById('userForm');
            const method = document.getElementById('userMethod');
            const passInput = document.getElementById('userPassword');

            document.getElementById('userMode').value = mode;
            document.getElementById('userId').value = data.id || '';

            if (mode === 'edit') {
                document.getElementById('userModalTitle').textContent = 'Edit Akun Pengguna';
                form.action = updateUrl + data.id;
                method.disabled = false;
                passInput.required = false;
                document.getElementById('passwordReqStar').classList.add('hidden');
                document.getElementById('passwordHint').classList.remove('hidden');
            } else {
                document.getElementById('userModalTitle').textContent = 'Tambah Akun Baru';
                form.action = storeUrl;
                method.disabled = true;
                passInput.required = true;
                document.getElementById('passwordReqStar').classList.remove('hidden');
                document.getElementById('passwordHint').classList.add('hidden');
            }

            document.getElementById('userName').value = data.name || '';
            document.getElementById('userEmail').value = data.email || '';
            document.getElementById('userRole').value = data.role || 'student';
            document.getElementById('userNpm').value = data.npm || '';
            document.getElementById('userMajor').value = data.major || '';
            document.getElementById('userPhone').value = data.phone || '';
            passInput.value = '';

            toggleStudentFields();
            document.getElementById('userModal').classList.remove('hidden');
            document.getElementById('userName').focus();
        }

        function closeUserModal() {
            document.getElementById('userModal').classList.add('hidden');
        }

        document.getElementById('userModal').addEventListener('click', function(e) {
            if (e.target === this) closeUserModal();
        });

        @if($errors -> any() && !$errors -> has('delete'))
        openUserModal(@json(old('_mode', 'create')), {
            id: @json(old('_id', '')),
            name: @json(old('name', '')),
            email: @json(old('email', '')),
            role: @json(old('role', 'student')),
            npm: @json(old('npm', '')),
            major: @json(old('major', '')),
            phone: @json(old('phone', '')),
        });
        @endif
    </script>

    @include('admin.partials.footer')
</body>

</html>