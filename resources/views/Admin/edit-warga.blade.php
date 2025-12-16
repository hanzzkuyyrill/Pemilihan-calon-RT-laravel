@extends('layout.main')

@section('content')
  <div class="container mt-4">

    <!-- Judul Halaman -->
    <h3 class="mb-4">
      <span class="text-primary">✏️ Edit Data Warga</span>
    </h3>

    <!-- Card Form -->
    <div class="card shadow-sm">
      <div class="card-body">

        <form action="{{ route('admin.warga.update', $warga->id) }}" method="POST">
          @csrf
          @method('PUT')

          <!-- Nama -->
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $warga->nama) }}" required>
          </div>

          <!-- Nomor KK -->
          <div class="mb-3">
            <label class="form-label">Nomor KK</label>
            <input type="text" name="no_kk" class="form-control" value="{{ old('no_kk', $warga->no_kk) }}" required
              minlength="16" maxlength="16" pattern="\d{16}"
              oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);">
            <small class="text-muted">*Wajib 16 digit</small>
          </div>


          <!-- NIK -->
          <div class="mb-3">
            <label class="form-label">NIK</label>
            <input type="text" name="nik" class="form-control" value="{{ old('nik', $warga->nik) }}" required
              minlength="16" maxlength="16" pattern="\d{16}"
              oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);">
            <small class="text-muted">*Wajib 16 digit</small>
          </div>


          <!-- Nomor HP -->
          <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $warga->no_hp) }}" required>
            <small class="text-muted">*Nomor anda yang aktif</small>
          </div>

          <!-- Blok Rumah -->
          <div class="mb-3">
            <label class="form-label">Blok Rumah</label>
            <input type="text" name="blok_rumah" class="form-control" value="{{ old('blok_rumah', $warga->blok_rumah) }}"
              required>
            <small class="text-muted">Contoh: A12</small>
          </div>

          <!-- Tombol Aksi -->
          <div class="d-flex justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
              ← Kembali
            </a>

            <button type="submit" class="btn btn-success">
              💾 Simpan Perubahan
            </button>
          </div>

        </form>

      </div>
    </div>

  </div>
@endsection