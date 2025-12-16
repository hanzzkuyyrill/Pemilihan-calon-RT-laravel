@extends('layout.auth')

@section('title', 'Pilih Peran Login')

@section('content')
  <div class="container-login">
    <div class="left-box">
      <img src="/images/voteinfix.png" width="175" alt="Voting Illustration">




      <h2>Welcome!</h2>
      <p style="margin-bottom: 0px;">
        Selamat Datang !
      </p>
      <p style="margin-top: 0px;">
        Para Warga RT 20, RW 05, Kec. Muara bulian, Kab. Batanghari
      </p>
    </div>

    <div class="right-box">
      <h3>Log In</h3>
      <p>Silahkan pilih peran anda dalam sistem aspirasi ini</p>

      <div class="buttons">

        <!-- TOMBOL ADMIN (BIRU) -->
        <a href="{{ route('auth.login.admin') }}" class="btn-admin">Admin</a>

        <span>Atau</span>

        <!-- TOMBOL WARGA / PEMILIH (KUNING) -->
        <a href="{{ route('auth.login.user') }}" class="btn-warga">Pemilih</a>

        <!-- TOMBOL KEMBALI KE HOMEPAGE -->
        <a href="{{ url('/') }}" class="btn-back">Kembali</a>

      </div>
    </div>
  </div>
@endsection


@push('styles')
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #d6f1ff, #3495EC);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container-login {
      display: flex;
      width: 900px;
      height: 500px;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
    }

    /* LEFT PANEL */
    .left-box {
      flex: 1;
      background: #3495EC;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 35px;
      text-align: center;
    }

    .left-box h2 {
      font-size: 26px;
      margin-top: 15px;
      color: #ffff;
      font-weight: 700;
    }

    .left-box p {
      font-size: 14px;
      color: #ffff;
      margin-top: 10px;
      line-height: 1.5;
    }

    /* RIGHT PANEL */
    .right-box {
      flex: 1;
      background: #fff;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 50px;
    }

    .right-box h3 {
      font-size: 24px;
      font-weight: 700;
      color: #333;
      margin-bottom: 10px;
    }

    .right-box p {
      color: #666;
      font-size: 14px;
      margin-bottom: 30px;
    }

    .buttons {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    /* BUTTON ADMIN (BIRU) */
    .btn-admin {
      width: 200px;
      padding: 12px 0;
      background: #3495EC;
      color: white;
      text-align: center;
      border-radius: 25px;
      text-decoration: none;
      font-size: 15px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(0, 120, 255, 0.3);
      transition: 0.3s;
      margin-bottom: 10px;
    }

    .btn-admin:hover {
      background: #0069d9;
    }

    /* BUTTON WARGA (KUNING) */
    .btn-warga {
      width: 200px;
      padding: 12px 0;
      background: #ff7a00;
      color: #ffff;
      text-align: center;
      border-radius: 25px;
      text-decoration: none;
      font-size: 15px;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(255, 183, 50, 0.3);
      transition: 0.3s;
      margin-bottom: 10px;
    }

    .btn-warga:hover {
      background: #ff9f00;
    }

    .buttons span {
      margin: 10px 0;
      font-weight: 500;
      color: #888;
    }

    @media screen and (max-width: 768px) {
      .container-login {
        flex-direction: column;
        width: 95%;
        height: auto;
      }

      .left-box,
      .right-box {
        width: 100%;
        height: auto;
      }
    }
  </style>
@endpush