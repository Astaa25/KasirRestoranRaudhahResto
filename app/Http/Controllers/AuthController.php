<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('Auth.login');
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'username' => 'required|string|max:255',
                'password' => 'required|string|min:3'
            ]);

            // cari user
            $user = Karyawan::where('username', $request->username)->first();

            if (!$user) {
                return back()->with('error', 'Username tidak ditemukan!');
            }

            if (!Hash::check($request->password, $user->password)) {
                // Log failed login attempt
                \Log::warning('Failed login attempt', [
                    'username' => $request->username,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                
                return back()->with('error', 'Password salah!');
            }

            // simpan session untuk Auth Laravel
            Auth::login($user);
            
            // simpan session manual untuk nama
            session(['nama' => $user->nama]);

            // Log successful login
            \Log::info('Successful login', [
                'user_id' => $user->id_karyawan,
                'username' => $user->username,
                'role' => $user->role,
                'ip' => $request->ip()
            ]);

            // redirect sesuai role
            if (strtolower($user->role) === 'admin') {
                // Set flag untuk animasi welcome
                session(['show_welcome_animation' => true]);
                return redirect()->route('admin.dashboard');
            }

            if (strtolower($user->role) === 'kasir') {
                // Set flag untuk animasi welcome
                session(['show_welcome_animation' => true]);
                return redirect()->route('kasir.meja.index');
            }

            return back()->with('error', 'Role pengguna tidak dikenali!');
            
        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
        }
    }

    public function logout()
    {
        try {
            $user = auth()->user();
            $currentSessionId = session()->getId();
            
            // Log logout
            if ($user) {
                \Log::info('User logout', [
                    'user_id' => $user->id_karyawan,
                    'username' => $user->username,
                    'role' => $user->role,
                    'session_id' => $currentSessionId
                ]);
                
                // Cleanup device session mapping
                $sessionDeviceData = cache()->get('session_device_' . $currentSessionId);
                if ($sessionDeviceData) {
                    $deviceFingerprint = $sessionDeviceData['device_fingerprint'];
                    cache()->forget('device_active_session_' . $deviceFingerprint);
                    cache()->forget('session_device_' . $currentSessionId);
                }
            }
            
            Auth::logout();
            session()->flush();
            
            return redirect()->route('login');
            
        } catch (\Exception $e) {
            \Log::error('Logout error: ' . $e->getMessage());
            // Force logout even if error
            Auth::logout();
            session()->flush();
            return redirect()->route('login');
        }
    }
}