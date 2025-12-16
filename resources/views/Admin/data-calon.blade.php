@extends('layout.main')

@section('content')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Calon RT</h3>
    <a href="{{ route('admin.calon.create') }}" class="btn btn-primary">+ Tambah Calon RT</a>
  </div>

  @if ($calons->isEmpty())
  <div class="alert alert-info text-center">
    Belum ada data calon RT. Silakan tambahkan calon baru.
  </div>
  @else
  <table class="table table-bordered table-striped">
    <thead class="table-color">
      <tr>
        <th>Foto</th>
        <th>Nama</th>
        <th>Blok Rumah</th>
        <th>Visi</th>
        <th>Misi</th>
        <th class="text-center">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($calons as $calon)
      <tr>
        <td><img src="{{ asset('storage/' . $calon->foto) }}" width="60" class="rounded"></td>
        <td>{{ $calon->nama }}</td>
        <td>{{ $calon->blok_rumah }}</td>
        <td>{{ Str::limit($calon->visi, 50) }}</td>
        <td>{{ Str::limit($calon->misi, 50) }}</td>
        <td class="text-center">
          <a href="{{ route('admin.calon.edit', $calon->id) }}" class="btn btn-warning btn-sm">Edit</a>

          <!-- Tombol Hapus -->
          <form action="{{ route('admin.calon.delete', $calon->id) }}" method="POST" class="d-inline delete-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" data-nama="{{ $calon->nama }}">
              Hapus
            </button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @endif
</div>

<!-- Script SweetAlert2 -->
@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const deleteForms = document.querySelectorAll('.delete-form');

    deleteForms.forEach(form => {
      form.addEventListener('submit', function(e) {
        e.preventDefault(); // Hentikan submit langsung

        const nama = form.querySelector('button').getAttribute('data-nama');

        Swal.fire({
          title: 'Yakin ingin menghapus?',
          html: `Data calon <strong>${nama}</strong> akan dihapus secara permanen!`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Ya, hapus!',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            form.submit(); // Kirim form setelah konfirmasi
          }
        });
      });
    });
  });
</script>
@endpush
@endsection