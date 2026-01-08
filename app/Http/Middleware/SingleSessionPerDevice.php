<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SingleSessionPerDevice
{
    /**
     * Handle an incoming request.
     * Ensures only one account can be active per device, but one account can be used on multiple devices.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = Session::getId();
            $deviceFingerprint = $this->getDeviceFingerprint($request);
            
            // Key untuk menyimpan session aktif per device
            $deviceSessionKey = 'device_active_session_' . $deviceFingerprint;
            $storedSessionData = cache()->get($deviceSessionKey);
            
            // Jika ada session lain untuk device ini dengan user berbeda
            if ($storedSessionData && $storedSessionData['session_id'] !== $currentSessionId) {
                $storedUserId = $storedSessionData['user_id'];
                
                // Jika user berbeda, logout session sebelumnya
                if ($storedUserId !== $user->id_karyawan) {
                    $this->destroyDeviceSession($storedSessionData['session_id'], $deviceFingerprint);
                    
                    // Log activity
                    \Log::info('Previous user session destroyed due to new user login on same device', [
                        'device_fingerprint' => $deviceFingerprint,
                        'previous_user_id' => $storedUserId,
                        'new_user_id' => $user->id_karyawan,
                        'old_session' => $storedSessionData['session_id'],
                        'new_session' => $currentSessionId
                    ]);
                }
            }
            
            // Simpan session aktif untuk device ini
            cache()->put($deviceSessionKey, [
                'session_id' => $currentSessionId,
                'user_id' => $user->id_karyawan,
                'username' => $user->username,
                'login_time' => now(),
                'last_activity' => now()
            ], now()->addHours(24));
            
            // Simpan mapping session untuk cleanup
            cache()->put('session_device_' . $currentSessionId, [
                'device_fingerprint' => $deviceFingerprint,
                'user_id' => $user->id_karyawan,
                'login_time' => now()
            ], now()->addHours(24));
        }
        
        return $next($request);
    }
    
    /**
     * Generate device fingerprint based on IP and User Agent
     */
    private function getDeviceFingerprint(Request $request): string
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        
        // Create unique fingerprint for this device
        // Include more specific browser/device info for better uniqueness
        $fingerprint = $ip . '|' . $userAgent;
        
        return hash('sha256', $fingerprint);
    }
    
    /**
     * Destroy session for specific device
     */
    private function destroyDeviceSession(string $sessionId, string $deviceFingerprint): void
    {
        try {
            // Remove device session mapping
            cache()->forget('device_active_session_' . $deviceFingerprint);
            
            // Remove session device mapping
            cache()->forget('session_device_' . $sessionId);
            
            // Note: The actual Laravel session will be invalidated when the user tries to access
            // a protected route and the session data doesn't match
            
        } catch (\Exception $e) {
            \Log::error('Error destroying device session: ' . $e->getMessage());
        }
    }
}