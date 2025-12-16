@extends('layout.main')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">➕ Tambah Data Calon RT</h3>

  <div class="card shadow-sm">
    <div class="card-body">
      {{-- Form untuk tambah data calon RT --}}
      <form action="{{ route('admin.calon.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama Calon RT --}}
        <div class="mb-3">
          <label for="nama" class="form-label">Nama Calon RT</label>
          <input
            type="text"
            name="nama"
            id="nama"
            class="form-control"
            placeholder="Masukkan nama calon RT"
            required>
        </div>

        {{-- Blok Rumah --}}
        <div class="mb-3">
          <label for="blok_rumah" class="form-label">Blok Rumah</label>
          <input
            type="text"
            name="blok_rumah"
            id="blok_rumah"
            class="form-control"
            placeholder="Masukkan blok rumah"
            required>
        </div>

        {{-- Upload Foto Calon RT --}}
        <div class="mb-3">
          <label for="foto" class="form-label">Upload Foto Calon RT</label>

          <div id="foto-container" class="position-relative d-inline-block mt-2">
            {{-- Preview foto --}}
            <img id="preview" src="#" alt="Preview Foto" width="150" class="rounded shadow" style="display:none;">
            {{-- Tombol hapus foto --}}
            <button type="button" id="btn-hapus" class="btn btn-sm btn-danger position-absolute top-0 start-100 translate-middle" style="display:none;">✕</button>
          </div>

          <input
            type="file"
            name="foto"
            id="foto"
            class="form-control mt-3"
            accept="image/*"
            required>
          <small class="text-muted">Format: JPG, JPEG, PNG — maksimal 2MB</small>
        </div>

        {{-- Visi --}}
        <div class="mb-3">
          <label for="visi" class="form-label">Visi</label>
          <textarea
            name="visi"
            id="visi"
            class="form-control"
            rows="3"
            placeholder="Tulis visi calon RT"
            required></textarea>
        </div>

        {{-- Misi --}}
        <div class="mb-3">
          <label for="misi" class="form-label">Misi</label>
          <textarea
            name="misi"
            id="misi"
            class="form-control"
            rows="4"
            placeholder="Tulis misi calon RT"
            required></textarea>
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex justify-content-between">
          <a href="{{ route('admin.data-calon') }}" class="btn btn-secondary">⬅ Kembali</a>
          <button type="submit" class="btn btn-success">💾 Simpan Data Calon RT</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Script: Preview + Tukar Foto + Hapus Foto --}}
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const fileInput = document.getElementById('foto');
    const preview = document.getElementById('preview');
    const btnHapus = document.getElementById('btn-hapus');

    // Saat pilih foto baru
    fileInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        btnHapus.style.display = 'block';
      };
      reader.readAsDataURL(file);
    });

    // Saat klik tombol hapus
    btnHapus.addEventListener('click', function() {
      const confirmDelete = confirm("Apakah Anda yakin ingin menghapus foto ini?");
      if (!confirmDelete) return;

      preview.src = '#';
      preview.style.display = 'none';
      btnHapus.style.display = 'none';
      fileInput.value = ''; // reset file input agar bisa upload lagi
    });
  });
</script>
@endsection