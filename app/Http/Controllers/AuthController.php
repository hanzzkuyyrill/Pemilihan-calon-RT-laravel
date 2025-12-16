<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warga;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
  /**
   * Show role choice page (Admin / Pemilih)
   */
  public function showLogin(): View
  {
    return view('Auth.Login');
  }

  /**
   * Show admin login page
   */
  public function showLoginAdmin(): View
  {
    return view('Auth.LoginAdmin');
  }

  /**
   * Process admin login (simple example).
   * NOTE: for production use a users table with hashed passwords and Auth::attempt().
   */
  public function loginAdminProcess(Request $request): RedirectResponse
  {
    $this->clearOldValidation($request);

    $key = $this->throttleKey('admin', $request->ip(), $request->input('username', ''));

    if (RateLimiter::tooManyAttempts($key, 5)) {
      $seconds = RateLimiter::availableIn($key);
      return back()->withErrors(['username' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."]);
    }

    $data = $request->validate([
      'username' => 'required|string',
      'password' => 'required|string',
    ]);

    // Use env for temporary admin credentials (change to real auth later)
    $adminUsername = env('ADMIN_USERNAME', 'admin123');
    $adminPassword = env('ADMIN_PASSWORD', '12345678');

    if ($data['username'] === $adminUsername && $data['password'] === $adminPassword) {
      RateLimiter::clear($key);

      // store admin data in session
      session([
        'is_admin'       => true,
        'admin_username' => $data['username'],
        'user_role'      => 'admin',
      ]);

      Log::info('Admin login success', ['username' => $data['username'], 'ip' => $request->ip()]);

      return redirect()->route('admin.dashboard');
    }

    // failed attempt
    RateLimiter::hit($key, 60 * 5);
    Log::warning('Failed admin login attempt', [
      'username' => $request->input('username'),
      'ip' => $request->ip(),
      'time' => now()->toDateTimeString(),
    ]);

    return back()->withInput()->withErrors(['username' => 'Username atau password admin salah.']);
  }

  /**
   * Show user (pemilih) login page
   */
  public function showLoginUser(): View
  {
    return view('Auth.LoginUser');
  }

  /**
   * Process user login using only NIK + No.KK
   */
  public function loginUserProcess(Request $request): RedirectResponse
  {
    $this->clearOldValidation($request);

    $key = $this->throttleKey('user', $request->ip(), $request->input('nik', ''));

    if (RateLimiter::tooManyAttempts($key, 8)) {
      $seconds = RateLimiter::availableIn($key);
      return back()->withErrors(['nik' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."])->withInput();
    }

    $data = $request->validate([
      'nik'   => 'required|digits_between:8,20|numeric',
      'no_kk' => 'required|digits_between:8,20|numeric',
    ], [
      'nik.required' => 'NIK wajib diisi.',
      'no_kk.required' => 'No.KK wajib diisi.',
    ]);

    // find warga by nik & no_kk
    $warga = Warga::where('nik', $data['nik'])->where('no_kk', $data['no_kk'])->first();

    if (! $warga) {
      Log::info('Failed warga login', [
        'nik' => $data['nik'],
        'no_kk' => $data['no_kk'],
        'ip'  => $request->ip(),
        'time' => now()->toDateTimeString(),
      ]);

      RateLimiter::hit($key, 60 * 10);

      $msg = 'Nomor NIK dan No.KK tidak terdaftar. Mohon lapor kepada Ketua RT untuk didaftarkan.';
      return back()->withInput()->withErrors(['nik' => $msg]);
    }

    // success
    RateLimiter::clear($key);

    session([
      'warga_id'   => $warga->id,
      'warga_nama' => $warga->nama,
      'user_role'  => 'warga',
    ]);

    Log::info('Warga login success', ['warga_id' => $warga->id, 'nik' => $warga->nik, 'ip' => $request->ip()]);

    // redirect to user main/dashboard (ensure route exists)
    return redirect()->route('user.dashboard');
  }

  /**
   * Logout both admin and user
   */
  public function logout(Request $request): RedirectResponse
  {
    $keys = ['is_admin', 'admin_username', 'warga_id', 'warga_nama', 'user_role'];
    foreach ($keys as $k) {
      session()->forget($k);
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('auth.choose')->with('success', 'Berhasil logout.');
  }

  /**
   * Create a unique throttle key for login attempts
   */
  protected function throttleKey(string $type, string $ip, ?string $identifier = null): string
  {
    $id = $identifier ? ':' . substr($identifier, 0, 10) : '';
    return "login:{$type}:{$ip}{$id}";
  }

  /**
   * Clear old validation errors from the session (helper).
   */
  protected function clearOldValidation(Request $request): void
  {
    // ensures old validation messages don't persist unexpectedly
    $request->session()->forget('errors');
  }
}
