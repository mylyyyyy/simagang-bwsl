<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Untuk model User (staff)
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Untuk hashing password
use Illuminate\Validation\Rule; // Untuk validasi unique email

class ProfileStaffController extends Controller
{
    /**
     * Menampilkan form pengaturan profil untuk staf yang sedang login.
     *
     * @return \Illuminate\View\View
     */
    public function edit()
    {
        $user = Auth::user(); // User yang sedang login adalah staf

        return view('staff.profile.edit', compact('user'));
    }

    /**
     * Memproses update data profil staf (nama, email, phone, ) dan password.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user(); // User staf yang sedang login

        // Validasi data user
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id), // Abaikan email sendiri saat update
            ],
            'phone' => 'nullable|string|max:20',
           
            'current_password' => 'nullable|string', // Untuk validasi password saat ganti password
            'new_password' => 'nullable|string|min:6|confirmed', // Password baru
            'profile_picture_base64' => 'nullable|string', // Untuk upload foto profil Base64
        ]);

        // Update data User
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
       

        // Logika simpan foto profil Base64
        if ($request->filled('profile_picture_base64')) {
            $user->profile_picture = $request->input('profile_picture_base64');
        } else if ($request->has('remove_profile_picture')) { // Jika ada checkbox untuk menghapus foto
            $user->profile_picture = null;
        }

        // Logika ganti password
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak cocok.'])->withInput();
            }
            $user->password = Hash::make($request->new_password);
        }
        $user->save();

        return redirect()->route('staff.profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }
}
