<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    private function getUser()
    {
        // Ambil model User dari database berdasarkan ID pengguna yang sedang login.
        return User::findOrFail(Auth::id());
    }

    public function show()
    {
        // AMBIL DARI DATABASE, BUKAN OBJECT DUMMY!
        $user = $this->getUser();

        // Split name jadi first_name dan last_name untuk form
        $nameParts = explode(' ', $user->name, 2);
        $user->first_name = $nameParts[0] ?? '';
        $user->last_name = $nameParts[1] ?? '';

        return view('profile.index', ['user' => $user, 'title' => 'Profil Pengguna']);
    }

    public function updateProfile(Request $request)
    {
        $user = $this->getUser();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => 'required|string|max:20',
        ]);

        // Gabungkan first_name dan last_name
        $name = trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''));

        // Update database
        $updated = $user->update([
            'name' => $name,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updateAddress(Request $request)
    {
        $user = $this->getUser();

        $validated = $request->validate([
            'province' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'village' => 'required|string|max:255',
            'address_detail' => 'nullable|string',
        ]);


        $updated = $user->update($validated);

        return redirect()->route('profile.show')->with('success', 'Alamat berhasil diperbarui!');
    }

    public function updateBanner(Request $request)
    {
        $request->validate([
            'banner' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = $this->getUser();

        // Hapus banner lama
        if ($user->banner && Storage::disk('public')->exists($user->banner)) {
            Storage::disk('public')->delete($user->banner);
        }

        // Simpan banner baru
        $path = $request->file('banner')->store('banners', 'public');
        $user->update(['banner' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Banner berhasil diperbarui!',
            'path' => Storage::url($path)
        ]);
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = $this->getUser();

        // Hapus avatar lama
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Simpan avatar baru
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Avatar berhasil diperbarui!',
            'path' => Storage::url($path)
        ]);
    }
}
