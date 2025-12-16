@extends('layout.main')

@section('content')
<div class="container mt-4">
  <h3 class="mb-4">✏️ Edit Data Calon RT</h3>

  <div class="card shadow-sm">
    <div class="card-body">
      <form action="{{ route('admin.calon.update', $calon->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama --}}
        <div class="mb-3">
          <label class="form-label">Nama Calon RT</label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama', $calon->nama) }}" required>
        </div>

        {{-- Blok Rumah --}}
        <div class="mb-3">
          <label class="form-label">Blok Rumah</label>
          <input type="text" name="blok_rumah" class="form-control" value="{{ old('blok_rumah', $calon->blok_rumah) }}" required>
        </div>

        {{-- Foto --}}
        <div class="mb-3">
          <label class="form-label">Foto Calon RT</label>

          <div id="foto-container" class="position-relative d-inline-block mt-2">
            @if ($calon->foto)
            <img id="preview" src="{{ asset('storage/' . $calon->foto) }}" alt="Foto Calon" width="150" class="rounded shadow">
            <button type="button" id="btn-hapus" class="btn btn-sm btn-danger position-absolute top-0 start-100 translate-middle">✕</button>
            @else
            <img id="preview" src="#" alt="Preview" width="150" class="rounded shadow" style="display:none;">
            <button type="button" id="btn-hapus" class="btn btn-sm btn-danger position-absolute top-0 start-100 translate-middle" style="display:none;">✕</button>
            @endif
          </div>

          <input type="file" name="foto" id="foto" class="form-control mt-3" accept="image/*">
          <input type="hidden" name="hapus_foto" id="hapus_foto" value="0">
          <small class="text-muted">Kamu bisa tukar atau hapus foto sebelum menyimpan perubahan.</small>
        </div>

        {{-- Visi --}}
        <div class="mb-3">
          <label class="form-label">Visi</label>
          <textarea name="visi" class="form-control" rows="3" required>{{ old('visi', $calon->visi) }}</textarea>
        </div>

        {{-- Misi --}}
        <div class="mb-3">
          <label class="form-label">Misi</label>
          <textarea name="misi" class="form-control" rows="4" required>{{ old('misi', $calon->misi) }}</textarea>
        </div>

        <div class="d-flex justify-content-between">
          <a href="{{ route('admin.data-calon') }}" class="btn btn-secondary">⬅ Kembali</a>
          <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const fileInput = document.getElementById('foto');
    const preview = document.getElementById('preview');
    const btnHapus = document.getElementById('btn-hapus');
    const hapusFotoInput = document.getElementById('hapus_foto');

    // 🔁 Saat pilih foto baru
    fileInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (!file) return;

      const reader = new FileReader();
      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        btnHapus.style.display = 'block';
        hapusFotoInput.value = '0'; // reset kalau sebelumnya dihapus
      };
      reader.readAsDataURL(file);
    });

    // ❌ Saat klik tombol hapus
    btnHapus.addEventListener('click', function() {
      const confirmDelete = confirm("Apakah Anda yakin ingin menghapus foto ini?");
      if (!confirmDelete) return;

      preview.src = '#';
      preview.style.display = 'none';
      btnHapus.style.display = 'none';
      fileInput.value = ''; // reset file input
      hapusFotoInput.value = '1'; // tandai agar backend hapus kalau simpan
    });
  });
</script>
@endsection