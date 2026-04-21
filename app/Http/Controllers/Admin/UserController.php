<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // 🧍‍♂️ Daftar user
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // ✏️ Edit user
    public function edit(User $user)
    {
        // 🚫 Cegah edit akun sendiri
        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Anda tidak dapat mengedit akun Anda sendiri!');
        }

        // 🚫 Cegah edit superadmin utama
        if ($user->email === 'admin@example.com') {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Akun super admin utama tidak dapat diubah!');
        }

        // 🚫 Admin biasa tidak boleh edit admin atau super admin
        if (
            Auth::user()->role === 'admin' &&
            ($user->role === 'admin' || $user->role === 'super_admin')
        ) {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Anda tidak punya izin mengedit akun admin lain / superadmin!');
        }

        return view('admin.users.edit', compact('user'));
    }

 // 💾 Update user
public function update(Request $request, User $user)
{
    // 🚫 Cegah update akun sendiri
    if (Auth::id() === $user->id) {
        return redirect()->route('users.index')
            ->with('warning', '⚠️ Anda tidak dapat mengubah data akun Anda sendiri!');
    }

    // 🚫 Cegah update superadmin utama
    if ($user->email === 'admin@example.com') {
        return redirect()->route('users.index')
            ->with('warning', '⚠️ Akun superadmin utama tidak dapat diubah!');
    }

    // 🚫 Admin biasa tidak boleh update admin atau super_admin
    if (
        Auth::user()->role === 'admin' &&
        ($user->role === 'admin' || $user->role === 'super_admin')
    ) {
        return redirect()->route('users.index')
            ->with('warning', '⚠️ Anda tidak memiliki izin mengubah  akun admin lain  / superadmin!');
    }

    // 🚫 Admin biasa tidak boleh set role super_admin
    if (Auth::user()->role === 'admin' && $request->role === 'super_admin') {
        return redirect()->route('users.index')
            ->with('warning', '⚠️ Admin biasa tidak boleh mengubah role ke super admin!');
    }

    $request->validate([
        'name'  => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role'  => 'required',
    ]);

    // ✅ Admin biasa boleh set role 'user' atau 'admin', super admin bisa set apapun
    if (Auth::user()->role === 'admin' && !in_array($request->role, ['user','admin'])) {
        $request->merge(['role' => 'user']); // fallback aman
    }

    $user->update($request->only(['name', 'email', 'role']));

    return redirect()->route('users.index')
        ->with('success', '✅ User berhasil diperbarui.');
}


    // 🗑️ Hapus user
    public function destroy(User $user)
    {
        // 🚫 Cegah hapus diri sendiri
        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Anda tidak dapat menghapus akun Anda sendiri!');
        }

        // 🚫 Cegah hapus superadmin utama
        if ($user->email === 'admin@example.com') {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Akun superadmin utama tidak dapat dihapus!');
        }

        // 🚫 Admin biasa tidak boleh hapus admin atau super_admin
        if (
            Auth::user()->role === 'admin' &&
            ($user->role === 'admin' || $user->role === 'super_admin')
        ) {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Anda tidak memiliki izin untuk menghapus akun admin lain  / superadmin!');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', '🗑️ User berhasil dihapus.');
    }

    // 🔄 Ubah status aktif/nonaktif
    public function toggleStatus(User $user)
    {
        // 🚫 Cegah nonaktifkan diri sendiri
        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Anda tidak dapat menonaktifkan akun Anda sendiri!');
        }

        // 🚫 Cegah nonaktifkan superadmin utama
        if ($user->email === 'admin@example.com') {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Akun superadmin utama tidak dapat dinonaktifkan!');
        }

        // 🚫 Admin biasa tidak boleh menonaktifkan admin atau super admin
        if (
            Auth::user()->role === 'admin' &&
            ($user->role === 'admin' || $user->role === 'super_admin')
        ) {
            return redirect()->route('users.index')
                ->with('warning', '⚠️ Anda tidak punya izin menonaktifkan akun admin lain n / superadmin!');
        }

        // 🔁 Toggle status
        $user->is_active = !$user->is_active;
        $user->save();

        // Set pesan
        $message = $user->is_active
            ? 'Akun user telah diaktifkan kembali.'
            : 'Akun user telah diblacklist / dinonaktifkan.';

        return redirect()
            ->route('users.index')
            ->with('success', $message)
            ->with('status', $user->is_active ? 'active' : 'blacklisted');
    }
}
