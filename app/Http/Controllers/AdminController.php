<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\CalonRT;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
  // =================================================================
  //  DASHBOARD ADMIN
  // =================================================================
  public function dashboard(): View
  {
    $wargas = Warga::select('id', 'nik', 'no_kk', 'nama', 'no_hp', 'blok_rumah')
      ->orderBy('nama')
      ->get();

    $totalWarga = $wargas->count();

    // Ambil setting global
    $setting = Setting::firstOrCreate(['id' => 1]);

    return view('admin.dashboard', compact('wargas', 'totalWarga', 'setting'));
  }



  // =================================================================
  //  SIMPAN WAKTU VOTING (FORM DI DASHBOARD)
  // =================================================================
  public function setWaktuVoting(Request $request): RedirectResponse
  {
    $request->validate([
      'tanggal' => 'required|date',
      'jam' => 'required'
    ]);

    // Gabungkan tanggal + jam
    $datetime = $request->tanggal . ' ' . $request->jam . ':00';

    // Update atau insert ke tabel settings
    Setting::updateOrCreate(
      ['id' => 1],
      ['start_voting' => $datetime]
    );

    return back()->with('success', '⏳ Waktu voting berhasil diperbarui!');
  }



  // =================================================================
  //  API JSON UNTUK COUNTDOWN (REALTIME)
  // =================================================================
  public function getElectionTime()
  {
    $setting = Setting::firstOrCreate(['id' => 1]);

    return response()->json([
      'start_voting' => $setting->start_voting,
      'end_voting' => $setting->end_voting,
    ]);
  }



  // =================================================================
  //  DATA WARGA CRUD
  // =================================================================
  public function dataWarga(): View
  {
    $wargas = Warga::orderBy('nama')->get();
    $totalWarga = $wargas->count();

    return view('admin.dashboard', compact('wargas', 'totalWarga'));
  }

  public function createWarga(): View
  {
    return view('admin.create-warga');
  }

  public function storeWarga(Request $request): RedirectResponse
  {
    $validated = $request->validate([
      'no_kk' => 'required|numeric|digits_between:8,20',
      'nik' => 'required|numeric|digits_between:8,20|unique:wargas,nik',
      'nama' => 'required|string|max:100',
      'no_hp' => 'required|string|max:15',
      'blok_rumah' => 'required|string|max:10',
    ]);

    try {
      Warga::create($validated);
    } catch (\Throwable $e) {
      Log::error('Failed to create Warga: ' . $e->getMessage());
      return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data warga.');
    }

    return redirect()->route('admin.dashboard')->with('success', 'Data warga berhasil ditambahkan!');
  }

  public function editWarga(int $id): View
  {
    $warga = Warga::findOrFail($id);
    return view('admin.edit-warga', compact('warga'));
  }

  public function updateWarga(Request $request, int $id): RedirectResponse
  {
    $warga = Warga::findOrFail($id);

    $validated = $request->validate([
      'no_kk' => 'required|numeric|digits_between:8,20',
      'nik' => 'required|numeric|digits_between:8,20|unique:wargas,nik,' . $id,
      'nama' => 'required|string|max:100',
      'no_hp' => 'required|string|max:15',
      'blok_rumah' => 'required|string|max:10',
    ]);

    try {
      $warga->update($validated);
    } catch (\Throwable $e) {
      Log::error('Failed to update Warga: ' . $e->getMessage());
      return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui data warga.');
    }

    return redirect()->route('admin.dashboard')->with('success', 'Data warga berhasil diperbarui!');
  }

  public function deleteWarga(int $id): RedirectResponse
  {
    $warga = Warga::findOrFail($id);

    try {
      $warga->delete();
    } catch (\Throwable $e) {
      Log::error('Failed to delete Warga: ' . $e->getMessage());
      return back()->with('error', 'Gagal menghapus data warga.');
    }

    // Redirect ke halaman daftar warga (dashboard)
    return redirect()->route('admin.dashboard')->with('success', 'Data warga berhasil dihapus!');
  }




  // =================================================================
  //  DATA CALON RT CRUD
  // =================================================================
  public function dataCalon(): View
  {
    $calons = CalonRT::select('id', 'nama', 'blok_rumah', 'visi', 'misi', 'foto')
      ->orderBy('nama')
      ->get();

    return view('admin.data-calon', compact('calons'));
  }

  public function createCalon(): View
  {
    return view('admin.create-calon-rt');
  }

  public function storeCalon(Request $request): RedirectResponse
  {
    $validated = $request->validate([
      'nama' => 'required|string|max:100',
      'blok_rumah' => 'required|string|max:10',
      'visi' => 'required|string',
      'misi' => 'required|string',
      'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
      $validated['foto'] = $request->file('foto')->store('uploads/foto-calon', 'public');
    }

    try {
      CalonRT::create($validated);
    } catch (\Throwable $e) {
      Log::error('Failed to create CalonRT: ' . $e->getMessage());
      return back()->withInput()->with('error', 'Gagal menyimpan data calon RT.');
    }

    return redirect()->route('admin.data-calon')->with('success', 'Data calon RT berhasil ditambahkan!');
  }

  public function editCalon(int $id): View
  {
    $calon = CalonRT::findOrFail($id);
    return view('admin.edit-calon', compact('calon'));
  }

  public function updateCalon(Request $request, int $id): RedirectResponse
  {
    $calon = CalonRT::findOrFail($id);

    $validated = $request->validate([
      'nama' => 'required|string|max:100',
      'blok_rumah' => 'required|string|max:10',
      'visi' => 'required|string',
      'misi' => 'required|string',
      'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('foto')) {
      try {
        if ($calon->foto && Storage::disk('public')->exists($calon->foto)) {
          Storage::disk('public')->delete($calon->foto);
        }
        $validated['foto'] = $request->file('foto')->store('uploads/foto-calon', 'public');
      } catch (\Throwable $e) {
        Log::warning('Failed to replace calon foto: ' . $e->getMessage());
      }
    }

    try {
      $calon->update($validated);
    } catch (\Throwable $e) {
      Log::error('Failed to update CalonRT: ' . $e->getMessage());
      return back()->withInput()->with('error', 'Gagal memperbarui data calon.');
    }

    return redirect()->route('admin.data-calon')->with('success', 'Data calon RT berhasil diperbarui!');
  }

  public function deleteCalon(int $id): RedirectResponse
  {
    $calon = CalonRT::findOrFail($id);

    try {
      if ($calon->foto && Storage::disk('public')->exists($calon->foto)) {
        Storage::disk('public')->delete($calon->foto);
      }
      $calon->delete();
    } catch (\Throwable $e) {
      Log::error('Failed to delete CalonRT: ' . $e->getMessage());
      return back()->with('error', 'Gagal menghapus data calon RT.');
    }

    return redirect()->route('admin.data-calon')->with('success', 'Data calon RT berhasil dihapus!');
  }



  // =================================================================
  //  HASIL VOTING ADMIN
  // =================================================================
  public function jumlahVoting(): View
  {
    $calons = CalonRT::withCount('votes')
      ->orderByDesc('votes_count')
      ->get()
      ->map(function ($c) {
        return (object) [
          'id' => $c->id,
          'nama' => $c->nama,
          'foto_url' => $c->foto ? asset('storage/' . $c->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($c->nama),
          'blok_rumah' => $c->blok_rumah ?? '-',
          'visi' => $c->visi ?? '',
          'votes_count' => (int) ($c->votes_count ?? 0),
        ];
      });

    $totalVotes = $calons->sum('votes_count');

    return view('admin.jumlah-voting', compact('calons', 'totalVotes'));
  }
}
