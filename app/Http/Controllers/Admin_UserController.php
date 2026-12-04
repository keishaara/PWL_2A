<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Admin_UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('organization')->latest();

        if ($request->filled('role') && in_array($request->role, ['admin', 'organizer', 'student'], true)) {
            $query->where('role', $request->role);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'ilike', "%{$keyword}%")
                    ->orWhere('email', 'ilike', "%{$keyword}%")
                    ->orWhere('npm', 'ilike', "%{$keyword}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        $stats = [
            'total'     => User::count(),
            'student'   => User::where('role', 'student')->count(),
            'organizer' => User::where('role', 'organizer')->count(),
            'admin'     => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role'     => ['required', 'in:admin,organizer,student'],
            'password' => ['required', 'string', 'min:8'],
            'npm'      => ['nullable', 'string', 'max:20', 'unique:users,npm'],
            'major'    => ['nullable', 'string', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:20'],
        ], $this->messages());

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'role'     => $data['role'],
                'password' => $data['password'], // otomatis di-hash oleh cast model User
                'npm'      => $data['role'] === 'student' ? ($data['npm'] ?? null) : null,
                'major'    => $data['role'] === 'student' ? ($data['major'] ?? null) : null,
                'phone'    => $data['phone'] ?? null,
            ]);

            if ($data['role'] === 'organizer') {
                Organization::create([
                    'user_id' => $user->id,
                    'name'    => $user->name,
                ]);
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Akun '{$data['name']}' berhasil ditambahkan.");
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role'     => ['required', 'in:admin,organizer,student'],
            'password' => ['nullable', 'string', 'min:8'],
            'npm'      => ['nullable', 'string', 'max:20', 'unique:users,npm,' . $user->id],
            'major'    => ['nullable', 'string', 'max:255'],
            'phone'    => ['nullable', 'string', 'max:20'],
        ], $this->messages());

        if ($user->id === Auth::id() && $data['role'] !== 'admin') {
            return back()->withInput()->withErrors([
                'role' => 'Anda tidak dapat mengubah role akun admin Anda sendiri.',
            ]);
        }

        DB::transaction(function () use ($user, $data, $request) {
            $payload = [
                'name'  => $data['name'],
                'email' => $data['email'],
                'role'  => $data['role'],
                'npm'   => $data['role'] === 'student' ? ($data['npm'] ?? null) : null,
                'major' => $data['role'] === 'student' ? ($data['major'] ?? null) : null,
                'phone' => $data['phone'] ?? null,
            ];

            if ($request->filled('password')) {
                $payload['password'] = $data['password'];
            }

            $user->update($payload);

            if ($data['role'] === 'organizer') {
                Organization::firstOrCreate(
                    ['user_id' => $user->id],
                    ['name' => $data['name']]
                );
            }
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Akun '{$data['name']}' berhasil diperbarui.");
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'delete' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        $newStatus = ! $user->is_active;

        DB::transaction(function () use ($user, $newStatus) {
            $user->update(['is_active' => $newStatus]);

            // Jika dinonaktifkan, putuskan sesi & token API aktifnya
            if (! $newStatus) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
                $user->tokens()->delete();
            }
        });

        $label = $newStatus ? 'diaktifkan kembali' : 'dinonaktifkan';

        return redirect()->route('admin.users.index')
            ->with('success', "Akun '{$user->name}' berhasil {$label}.");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->withErrors([
                'delete' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.',
            ]);
        }

        $name = $user->name;

        DB::transaction(function () use ($user) {
            // Putuskan sesi web & token API user yang sedang aktif
            DB::table('sessions')->where('user_id', $user->id)->delete();
            $user->tokens()->delete();

            // Soft delete (mengisi kolom deleted_at)
            $user->delete();
        });

        return redirect()->route('admin.users.index')
            ->with('success', "Akun '{$name}' berhasil dihapus.");
    }

    private function messages(): array
    {
        return [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email ini sudah digunakan akun lain.',
            'role.required'     => 'Role wajib dipilih.',
            'role.in'           => 'Role tidak valid.',
            'password.required' => 'Password wajib diisi untuk akun baru.',
            'password.min'      => 'Password minimal 8 karakter.',
            'npm.unique'        => 'NPM ini sudah digunakan akun lain.',
        ];
    }
}