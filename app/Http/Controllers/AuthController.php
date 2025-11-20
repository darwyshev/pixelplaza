<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Halaman login
    public function showLogin()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        
        return view('auth.login')->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // Proses login manual
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            // Check apakah user suspend
            $user = Auth::user();
            
            // Validasi user exists dan check suspended
            if ($user && method_exists($user, 'isSuspended') && $user->isSuspended()) {
                // Logout user jika suspended
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                // Simpan user ID ke session untuk menampilkan suspended info
                if (isset($user->id)) {
                    $request->session()->put('suspended_user_id', $user->id);
                }
                
                return redirect()->route('user.suspended');
            }
            
            // Regenerate session untuk keamanan
            $request->session()->regenerate();
            
            return redirect('/dashboard')->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Halaman register
    public function showRegister()
    {
        // Jika sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        
        return view('auth.register')->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // Proses register manual
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // Proses logout penjual dengan session management lengkap
    public function logout(Request $request)
    {
        // Get user sebelum logout
        $user = $request->user();
        
        // Hapus remember token jika ada
        if ($user) {
            $user->update(['remember_token' => null]);
        }
        
        // Logout user
        Auth::logout();
        
        // Invalidate session
        $request->session()->invalidate();
        
        // Regenerate CSRF token
        $request->session()->regenerateToken();
        
        // Redirect ke login page
        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
            ]);
    }

    // Redirect ke Google / Facebook
    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    // Callback dari Google / Facebook
    public function handleProviderCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            $user = User::firstOrCreate(
                ['email' => $socialUser->getEmail()],
                [
                    'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'password' => Hash::make(uniqid()), // random password
                ]
            );

            Auth::login($user);
            return redirect('/dashboard')->with('success', 'Login berhasil dengan ' . $provider . '!');

        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'social' => 'Gagal login dengan ' . $provider . '. Silakan coba lagi.',
            ]);
        }
    }

    // ======================= ADMIN AUTHENTICATION =======================

    // Halaman login admin
    public function showLoginAdmin()
    {
        // Jika sudah login sebagai admin, redirect ke dashboard admin
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('auth.loginadmin')->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // Proses login admin
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Coba login dengan guard admin
        if (Auth::guard('admin')->attempt($credentials)) {
            // Regenerate session untuk keamanan
            $request->session()->regenerate();
            
            return redirect()->route('admin.dashboard')->with('success', 'Login admin berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password admin salah.',
        ])->onlyInput('email');
    }

    // Logout admin - Tetap berfungsi tetapi tidak auto timeout
    public function logoutAdmin(Request $request)
    {
        // Logout admin
        Auth::guard('admin')->logout();
        
        // Invalidate session
        $request->session()->invalidate();
        
        // Regenerate CSRF token
        $request->session()->regenerateToken();
        
        // Redirect ke login admin dengan header no-cache
        return redirect()->route('loginadmin')
            ->with('success', 'Admin berhasil logout.')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
            ]);
    }

    // Dashboard user dengan auth check
    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $user = Auth::user();
        
        return view('dashboard.index', compact('user'))->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // My Link dengan auth check
    public function myLink()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        return view('dashboard.my-link')->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // Appearance dengan auth check
    public function appearance()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        return view('dashboard.appearance')->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // History dengan auth check
    public function history()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        return view('dashboard.history')->with([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT'
        ]);
    }

    // Halaman untuk menampilkan suspended user
    public function showSuspendedPage()
    {
        $userId = session('suspended_user_id');
        
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Data suspend tidak ditemukan');
        }

        $user = User::find($userId);
        
        // Validasi user exists, memiliki method isSuspended, dan user suspended
        if (!$user || !method_exists($user, 'isSuspended') || !$user->isSuspended()) {
            return redirect()->route('login')->with('error', 'Akun tidak sedang disuspend');
        }

        return view('suspended', compact('user'));
    }
}