<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\CalonRT;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WargaController extends Controller
{
  public function index(Request $request): View|RedirectResponse
  {
    $warga = $this->currentWarga();
    if (!$warga) {
      return redirect()->route('auth.login.user')->with('error', 'Silakan login untuk mengakses dashboard.');
    }

    return view('user.dashboarduser', [
      'warga' => $warga,
      'pengumumanBaru' => 3,
      'suratDiproses' => 1,
      'laporanBaru' => 0,
      'pengumuman' => [
        ['judul' => 'Gotong Royong Mingguan', 'isi' => 'Dilaksanakan hari Minggu pukul 07:30 WIB.'],
        ['judul' => 'Pembagian Sembako', 'isi' => 'Kamis minggu depan khusus warga RW 03.'],
        ['judul' => 'Jadwal Posyandu Balita', 'isi' => 'Setiap Jumat di Balai Warga.'],
      ],
      'totalWarga' => Warga::count(),
      'kandidats' => CalonRT::orderBy('nama')->take(3)->get(),
      'kegiatan' => [
        ['judul' => 'Sosialisasi Pilkada', 'excerpt' => 'Sosialisasi pemilihan RT', 'foto' => 'https://via.placeholder.com/600x400'],
        ['judul' => 'Pembagian Masker', 'excerpt' => 'Pembagian masker untuk warga', 'foto' => 'https://via.placeholder.com/600x400'],
        ['judul' => 'Posyandu', 'excerpt' => 'Kegiatan posyandu rutin', 'foto' => 'https://via.placeholder.com/600x400'],
      ]
    ]);
  }

  public function voteIndex(): View|RedirectResponse
  {
    $warga = $this->currentWarga();
    if (!$warga) {
      return redirect()->route('auth.login.user')->with('error', 'Silakan login terlebih dahulu.');
    }

    return view('user.dashboardvote', [
      'warga' => $warga,
      'kandidats' => CalonRT::orderBy('nama')->get(),
      'totalWarga' => Warga::count(),
    ]);
  }

  /** ========================
   *  🔥 Detail Kandidat (Visi Misi)
   * ======================== */
  public function showCandidate(int $id): View|RedirectResponse
  {
    $warga = $this->currentWarga();
    if (!$warga) {
      return redirect()->route('auth.login.user')->with('error', 'Silakan login terlebih dahulu.');
    }

    $kandidat = CalonRT::find($id);
    if (!$kandidat) {
      return redirect()->route('user.vote')->with('error', 'Kandidat tidak ditemukan.');
    }

    return view('user.candidateshow', compact('kandidat', 'warga'));
  }

  public function voteSubmit(Request $request, int $candidateId): RedirectResponse
  {
    $warga = $this->currentWarga();
    if (!$warga) {
      return redirect()->route('auth.login.user')->with('error', 'Silakan login untuk melakukan voting.');
    }

    $kandidat = CalonRT::find($candidateId);
    if (!$kandidat) {
      return back()->with('error', 'Kandidat tidak ditemukan.');
    }

    if (DB::table('votes')->where('user_id', $warga->id)->exists()) {
      return back()->with('error', 'Anda sudah memilih sebelumnya.');
    }

    DB::table('votes')->insert([
      'user_id' => $warga->id,
      'kandidat_id' => $candidateId,
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    return redirect()->route('user.vote')->with('success', 'Vote berhasil disimpan!');
  }

  public function voteResults(): View|RedirectResponse
  {
    $warga = $this->currentWarga();
    if (!$warga) {
      return redirect()->route('auth.login.user')->with('error', 'Silakan login untuk melihat hasil voting.');
    }

    $kandidats = CalonRT::orderBy('nama')->get();
    $votes = DB::table('votes')
      ->select('kandidat_id', DB::raw('COUNT(*) AS total'))
      ->groupBy('kandidat_id')
      ->pluck('total', 'kandidat_id')
      ->toArray();

    $sorted = $kandidats->map(function ($c) use ($votes) {
      return [
        'id' => $c->id,
        'nama' => $c->nama,
        'foto' => $c->foto ? asset('storage/' . $c->foto)
          : 'https://ui-avatars.com/api/?name=' . urlencode($c->nama),
        'votes' => $votes[$c->id] ?? 0,
      ];
    })->sortByDesc('votes')->values()->toArray();

    return view('user.jumlahvote', [
      'sorted' => $sorted,
      'totalVoting' => array_sum(array_column($sorted, 'votes')),
    ]);
  }

  protected function currentWarga(): ?Warga
  {
    if (session()->has('warga_id'))
      return Warga::find(session('warga_id'));
    if (Auth::guard('warga')->check())
      return Auth::guard('warga')->user();
    return null;
  }
}
