@extends('layout.main')

@section('content')
  <div class="container mt-4">
    <h3 class="mb-4">➕ Tambah Data Warga</h3>

    <div class="card shadow-sm">
      <div class="card-body">
        <form action="{{ route('admin.warga.store') }}" method="POST">
          @csrf

          {{-- Nama --}}
          <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" id="nama" placeholder="Masukkan nama lengkap" required>
          </div>

          {{-- Nomor KK --}}
          <div class="mb-3">
            <label for="no_kk" class="form-label">Nomor KK</label>
            <input type="text" name="no_kk" id="no_kk" class="form-control" placeholder="Masukkan Nomor KK" required
              minlength="16" maxlength="16" pattern="\d{16}"
              oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);">
            <small class="text-muted">*Wajib 16 digit angka</small>
          </div>


          {{-- NIK --}}
          <div class="mb-3">
            <label for="nik" class="form-label">NIK</label>
            <input type="text" name="nik" class="form-control" id="nik" placeholder="Masukkan NIK" maxlength="16"
              minlength="16" pattern="\d{16}" required onkeypress="return event.charCode >= 48 && event.charCode <= 57">
            <small class="text-muted">*Wajib 16 digit angka</small>
          </div>


          {{-- Nomor HP --}}
          <div class="mb-3">
            <label for="no_hp" class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" id="no_hp" placeholder="Masukkan nomor HP" maxlength="15"
              required onkeypress="return event.charCode >= 48 && event.charCode <= 57">
            <small class="text-muted">*Nomor anda yang aktif</small>
          </div>

          {{-- Blok Rumah --}}
          <div class="mb-3">
            <label for="blok_rumah" class="form-label">Blok Rumah</label>
            <input type="text" name="blok_rumah" class="form-control" id="blok_rumah" placeholder="Contoh: A12" required>
          </div>

          <div class="d-flex justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">⬅ Kembali</a>
            <button type="submit" class="btn btn-success">💾 Simpan Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  {{-- Script untuk mencegah huruf saat input atau paste --}}
  <script>
    document.querySelectorAll('#no_kk, #nik, #no_hp').forEach(input => {
      input.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
      });
    });
  </script>
@endsection