@extends('layout.main')

@section('content')
  <div class="container mt-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>📋 Data Warga (Total: {{ $totalWarga ?? 0 }})</h3>

      <form action="{{ route('auth.logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ===========================
    FORM SETTING WAKTU VOTING
    ============================ --}}
    <div class="card shadow-sm p-3 mb-4">
      <h5 class="mb-3">⚙ Atur Waktu Voting</h5>

      <form action="{{ route('admin.setWaktuVoting') }}" method="POST">
        @csrf

        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Tanggal Voting</label>
            <input type="date" class="form-control" name="tanggal"
              value="{{ $setting && $setting->start_voting ? \Carbon\Carbon::parse($setting->start_voting)->format('Y-m-d') : '' }}"
              required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Jam Voting</label>
            <input type="time" class="form-control" name="jam"
              value="{{ $setting && $setting->start_voting ? \Carbon\Carbon::parse($setting->start_voting)->format('H:i') : '' }}"
              required>
          </div>

          <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary w-100">Simpan Waktu</button>
          </div>
        </div>

      </form>

    </div>



    {{-- ===========================
    INFORMASI JAM / COUNTDOWN
    (CATATAN: kartu "Tanggal" DIHAPUS sesuai permintaan)
    ============================ --}}
    <div class="row g-3 mb-4">

      {{-- JAM --}}
      <div class="col-md-6">
        <div class="card text-center shadow-sm p-3">
          <h5>🕒 Jam</h5>
          <h2 id="jam" class="fw-bold"></h2>
        </div>
      </div>

      {{-- COUNTDOWN --}}
      <div class="col-md-6">
        <div class="card text-center shadow-sm p-3">
          <h5>⏳ Countdown Voting</h5>
          <h6 id="countdown" class="fw-bold text-primary"></h6>
        </div>
      </div>

    </div>


    {{-- Tombol Tambah Data --}}
    <a href="{{ route('admin.warga.create') }}" class="btn btn-primary mb-3">+ Tambah Warga</a>

    {{-- ======================
    TABEL WARGA
    ======================= --}}
    <div class="card shadow-sm">
      <div class="card-body p-3">
        <div class="table-responsive">
          <table class="table table-striped table-bordered align-middle text-center mb-0">
            <thead class="table-header-custom">
              <tr>
                <th>No</th>
                <th>No KK</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>No HP</th>
                <th>Blok Rumah</th>
                <th>Aksi</th>
              </tr>
            </thead>

            <tbody>
              @forelse ($wargas as $index => $warga)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  <td>{{ $warga->no_kk }}</td>
                  <td>{{ $warga->nik }}</td>
                  <td>{{ $warga->nama }}</td>
                  <td>{{ $warga->no_hp }}</td>
                  <td>{{ $warga->blok_rumah }}</td>
                  <td>
                    <a href="{{ route('admin.warga.edit', $warga->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('admin.warga.delete', $warga->id) }}" method="POST" class="d-inline delete-form">
                      @csrf
                      @method('DELETE')
                      <button type="button" class="btn btn-danger btn-sm btn-delete">Hapus</button>

                    </form>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center text-muted">Belum ada data warga</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection


{{-- ======================
SCRIPT
======================= --}}
@push('scripts')
  <script>
    document.addEventListener("DOMContentLoaded", function () {

      // ==== JAM REALTIME ====
      function updateClock() {
        const now = new Date();
        const jam = now.getHours().toString().padStart(2, '0');
        const menit = now.getMinutes().toString().padStart(2, '0');
        const detik = now.getSeconds().toString().padStart(2, '0');
        document.getElementById('jam').innerHTML = `${jam}:${menit}:${detik}`;
      }
      updateClock();
      setInterval(updateClock, 1000);

      // ==== COUNTDOWN START VOTING ====

      const startValue = @json(optional($setting)->start_voting);

      if (startValue) {
        const startTime = new Date(startValue).getTime();

        const timer = setInterval(function () {
          const now = new Date().getTime();
          const distance = startTime - now;

          // Jika sudah masuk waktu voting
          if (distance <= 0) {
            clearInterval(timer);
            document.getElementById("countdown").innerHTML =
              "✔ Voting Sudah Dimulai!";
            return;
          }

          const d = Math.floor(distance / (1000 * 60 * 60 * 24));
          const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          const s = Math.floor((distance % (1000 * 60)) / 1000);

          document.getElementById("countdown").innerHTML =
            `${d} hari ${h} jam ${m} menit ${s} detik`;

        }, 1000);
      } else {
        document.getElementById("countdown").innerHTML = "Belum diatur";
      }

      // Hapus konfirmasi (Swal dipakai bila ada)
      document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function () {
          const form = this.closest('form');

          if (window.Swal) {
            Swal.fire({
              title: 'Yakin?',
              text: "Data ini akan dihapus.",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#3085d6',
              confirmButtonText: 'Hapus',
              cancelButtonText: 'Batal'
            }).then((res) => {
              if (res.isConfirmed) form.submit();
            });
          } else {
            if (confirm('Yakin ingin menghapus?')) form.submit();
          }
        });
      });

    });
  </script>
@endpush