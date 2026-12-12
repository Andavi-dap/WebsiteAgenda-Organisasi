<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::whereRaw('LOWER(nama) = ?', [strtolower($request->nama)])->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $jabatan = $user->jabatan;
            $isAdmin = \App\Support\Role::isAdmin($jabatan);
            $sessionUser = $user->only(['nama', 'jabatan', 'foto']);
            $sessionUser['peran'] = $isAdmin ? 'Admin' : 'Pengguna Umum';
            $sessionUser['label_peran'] = $isAdmin ? 'Admin' : 'Anggota';
            $sessionUser['is_admin'] = $isAdmin;
            session(['user' => $sessionUser]);

            return redirect('/');
        }

        return back()->with('error', 'Nama / Password salah');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }

    public function profile()
    {
        $user = session('user');
        return view('profile', compact('user'));
    }
}
