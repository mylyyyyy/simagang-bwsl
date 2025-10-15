<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar staff
    public function kelolaStaff()
    {
        $staff = User::where('role', 'staff')->get();
        return view('dashboard.kelola-data-staff', compact('staff'));
    }

    // Form tambah staff
    public function createStaff()
    {
        return view('dashboard.staff-create');
    }

    // Simpan data staff baru
    public function storeStaff(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:15',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:staff', // Pastikan role diisi dan valid
        ]);
    
        // Simpan data staff
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role, // Simpan role
        ]);
    
        return redirect()->route('users.staff.index')->with('success', 'Staff berhasil ditambahkan.');
    }

    // Form edit staff
    public function editStaff($id)
    {
        $user = User::where('role', 'staff')->findOrFail($id);
        return view('dashboard.staff-edit', compact('user'));
    }

    // Update data staff
    public function updateStaff(Request $request, $id)
    {
        $user = User::where('role', 'staff')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.staff.index')->with('success', 'Data staff berhasil diperbarui.');
    }

    // Hapus data staff
    public function destroyStaff($id)
    {
        $user = User::where('role', 'staff')->findOrFail($id);
        $user->delete();

        return redirect()->route('users.staff.index')->with('success', 'Data staff berhasil dihapus.');
    }

    // Menampilkan daftar pemagang
    public function kelolaPemagang()
    {
        $pemagang = User::where('role', 'pemagang')->get();
        return view('dashboard.kelola-data-pemagang', compact('pemagang'));
    }
    // Simpan pemagang baru
public function storePemagang(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'nullable|string|max:20',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:pemagang',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect()->route('users.pemagang.index')->with('success', 'Pemagang berhasil ditambahkan.');
}

// Update pemagang
public function updatePemagang(Request $request, $id)
{
    $user = User::where('role', 'pemagang')->findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'nullable|string|max:20',
        'password' => 'nullable|string|min:6|confirmed',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
    ]);

    return redirect()->route('users.pemagang.index')->with('success', 'Data pemagang berhasil diperbarui.');
}

// Hapus pemagang
public function destroyPemagang($id)
{
    $user = User::where('role', 'pemagang')->findOrFail($id);
    $user->delete();

    return redirect()->route('users.pemagang.index')->with('success', 'Data pemagang berhasil dihapus.');
}

}