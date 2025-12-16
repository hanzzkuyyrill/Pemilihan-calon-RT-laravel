<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\CalonRT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
  /**
   * Simpan vote user
   */
  public function vote(Request $request, $id)
  {
    $userId = Auth::id();

    // Cek apakah user sudah pernah vote
    $cekVote = Vote::where('user_id', $userId)->first();
    if ($cekVote) {
      return back()->with('error', 'Anda sudah melakukan voting.');
    }

    // Simpan vote baru
    Vote::create([
      'user_id' => $userId,
      'calon_id' => $id,
    ]);

    return back()->with('success', 'Vote berhasil disimpan.');
  }

  /**
   * Halaman jumlah vote (USER)
   */
  public function jumlahVote()
  {
    // Ambil total vote per kandidat
    $voteData = Vote::selectRaw('calon_id, COUNT(*) as total')
      ->groupBy('calon_id')
      ->pluck('total', 'calon_id');

    // Ambil nama kandidat
    $kandidats = CalonRT::all();

    // Siapkan data grafik
    $labels = [];
    $values = [];

    foreach ($kandidats as $k) {
      $labels[] = $k->nama;
      $values[] = $voteData[$k->id] ?? 0;
    }

    return view('user.jumlahvote', [
      'labels' => $labels,
      'values' => $values,
      'kandidats' => $kandidats,
    ]);
  }

  /**
   * Halaman jumlah vote (ADMIN) → sama seperti user
   * tapi mengarah ke view admin
   */
  public function jumlahVoting()
  {
    // Ambil total vote per kandidat
    $voteData = Vote::selectRaw('calon_id, COUNT(*) as total')
      ->groupBy('calon_id')
      ->pluck('total', 'calon_id');

    // Ambil nama kandidat
    $kandidats = CalonRT::all();

    // Siapkan data grafik
    $labels = [];
    $values = [];

    foreach ($kandidats as $k) {
      $labels[] = $k->nama;
      $values[] = $voteData[$k->id] ?? 0;
    }

    return view('admin.jumlah-voting', [
      'labels' => $labels,
      'values' => $values,
      'kandidats' => $kandidats,
    ]);
  }
}
