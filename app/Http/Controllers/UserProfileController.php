<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

use Illuminate\Routing\Controller as BaseController;

class UserProfileController extends BaseController
{
    use AuthorizesRequests;

    public function __construct()
    {
        // Memastikan user harus login untuk mengakses controller ini
        $this->middleware('auth');
    }

    // ==========================
    // USER AREA
    // ==========================

    public function index()
    {
        $this->authorize('viewAny', UserProfile::class);
        
        $profiles = UserProfile::with(['user' => function($query) {
            $query->select('id', 'name', 'email', 'role');
        }])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.user-profiles.index', compact('profiles'));
    }

    public function show(UserProfile $profile)
    {
        $this->authorize('view', $profile);
        return view('admin.user-profiles.show', compact('profile'));
    }

    public function edit()
    {
        $profile = Auth::user()->profile ?? new UserProfile();
        return view('profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'nisn' => 'required|string|unique:user_profiles,nisn,' . Auth::user()->profile?->id,
            'address' => 'required|string',
            'birth_date' => 'required|date',
            'phone' => 'required|string|max:15',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        // Update user's display name
        $user = Auth::user();
        $user->name = $request->name;
        
        // Update password if provided
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
            }
            $user->password = Hash::make($request->new_password);
        }
        
        $user->save();

        // Get or create profile
        $profile = Auth::user()->profile;
        $wasIncomplete = !$profile || !$profile->is_complete;
        
        if (!$profile) {
            $profile = new UserProfile();
            $profile->user_id = Auth::id();
        }

        // Handle avatar upload (only for peminjam)
        if ($request->hasFile('avatar') && Auth::user()->role === 'peminjam') {
            // Delete old avatar if exists
            if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                Storage::disk('public')->delete($profile->avatar);
            }
            
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $profile->avatar = $avatarPath;
        }

        // Update profile data
        $profile->fill([
            'full_name' => $request->full_name,
            'nisn' => $request->nisn,
            'address' => $request->address,
            'birth_date' => $request->birth_date,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'is_complete' => true,
        ]);

        $profile->save();

        // Kirim notifikasi ke admin jika profil baru saja dilengkapi untuk pertama kali
        if ($wasIncomplete && $profile->is_complete) {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'profile_completed',
                    'title' => 'Profil User Lengkap',
                    'message' => $user->name . ' telah melengkapi profilnya.',
                    'loan_id' => null
                ]);
            }
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    // ==========================
    // ADMIN AREA
    // ==========================

    public function adminEdit(UserProfile $profile)
    {
        $this->authorize('update', $profile);
        return view('admin.user-profiles.edit', compact('profile'));
    }

    public function adminUpdate(Request $request, UserProfile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'nisn' => 'required|string|unique:user_profiles,nisn,' . $profile->id,
            'address' => 'required|string',
            'birth_date' => 'required|date',
            'phone' => 'required|string|max:15',
            'bio' => 'nullable|string|max:500',
        ]);

        $profile->update($request->only([
            'full_name',
            'nisn',
            'address',
            'birth_date',
            'phone',
            'bio'
        ]));

        return redirect()->route('admin.user-profiles.index')
            ->with('success', 'Data profil berhasil diperbarui');
    }

    public function destroy(UserProfile $profile)
    {
        $this->authorize('delete', $profile);

        $profile->delete();

        return redirect()->route('admin.user-profiles.index')
            ->with('success', 'Data profil berhasil dihapus');
    }
}
