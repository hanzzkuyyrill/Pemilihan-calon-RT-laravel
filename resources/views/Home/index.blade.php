@extends('Home.homepage')

@section('title', 'Portal Pemilihan RT Bulian')

@section('content')
  <nav class="navbar navbar-expand-lg navbar-dark bg-transparent fixed-top">
    <div class="container">
      <a class="navbar-brand fw-bold fs-2" href="#">
        <img src="/images/logo1.png" alt="Logo" style="width:35px; height:35px; object-fit:cover; border-radius:50%;">
        Votein
      </a>

    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero d-flex align-items-center justify-content-center text-center">
    <div>
      <h1 class="display-5 fw-bold text-white mb-3 text-center"
        style="font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">
        Selamat Datang di Website Pemilihan Calon RT
      </h1>

      <h3 class=" text-white "
        style="font-size: 20px; font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;">
        RT 20, RW 05, Kecamatan Muara Bulian, Kabupaten Batanghari
      </h3>

      <p class="lead text-white-50 mb-5">
        Mari bersama wujudkan lingkungan yang transparan dan demokratis.
      </p>

      {{-- Tombol login --}}
      <a href="{{ url('/login') }}" class="btn btn-lg fw-bold"
        style="margin-top: 40px; margin-bottom: 20px; width: 250px;
                                                                                                background-color: #ff8a00; color: white; border: none;">
        Login
      </a>

      {{-- Countdown & date styled clean --}}
      @if($setting && $setting->start_voting)
        <div class="text-white" style="margin-top: 60px;">

          <small class="opacity-75">Waktu pelaksanaan Pemilihan RT:</small>

          <h4 class="fw-bold text-white mt-1">
            {{ \Carbon\Carbon::parse($setting->start_voting)->translatedFormat('d F Y — H:i') }}
          </h4>

          <p class="fw-semibold mt-1">
            Menuju Pemilihan Pemilihan RT:
            <span id="countdown" class="fw-bold size-4" style="
                                    display: inline-block;
                                    background-color: #ff8a00;
                                    color: white;
                                    padding: 4px 10px;   /* background mengecil */
                                    border-radius: 4px;  /* opsional, kecil */
                                    margin-top: 6px;
                                  ">
            </span>
          </p>

        </div>
      @else
        <p class="text-danger fw-bold mt-3">Jadwal pemilihan belum ditentukan</p>
      @endif

    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3">
    <p>© 2025 Para Warga RT 20,RW 05, Kec. Muara Bulian, Kab. Batanghari</p>
  </footer>

  <style>
    .hero {
      height: 100vh;
      background: #3495EC;
    }
  </style>
@endsection

@push('scripts')

  @if($setting && $setting->start_voting)
    <script>
      document.addEventListener("DOMContentLoaded", function () {

        let countdownEl = document.getElementById('countdown');
        if (!countdownEl) return;

        let targetDate = "{{ \Carbon\Carbon::parse($setting->start_voting)->format('Y-m-d H:i:s') }}";
        const startTime = new Date(targetDate.replace(" ", "T")).getTime();

        let timer = setInterval(() => {
          const now = new Date().getTime();
          const distance = startTime - now;

          if (distance <= 0) {
            clearInterval(timer);
            countdownEl.innerHTML = "✔ Pemilihan sudah dimulai";
            return;
          }

          let d = Math.floor(distance / (1000 * 60 * 60 * 24));
          let h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          let m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
          let s = Math.floor((distance % (1000 * 60)) / 1000);

          // FIX: template literal harus tanpa spasi
          countdownEl.innerHTML = `${d} hari ${h} jam ${m} menit ${s} detik`;
        }, 1000);

      });
    </script>
  @endif
@endpush