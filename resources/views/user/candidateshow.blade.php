<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Kandidat — Vote</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    :root {
      --accent-start: #ff9a2a;
      --accent-end: #ff7a00;
    }

    body {
      font-family: Poppins;
      background: linear-gradient(180deg, #f7fbff, #eef7ff);
    }

    nav a {
      transition: .22s;
      padding: 6px 12px;
      border-radius: 8px;
    }

    nav a:hover {
      background: rgba(255, 154, 42, .12);
      color: var(--accent-end);
    }

    nav a.active {
      background: rgba(255, 154, 42, .14);
      color: var(--accent-end);
      font-weight: 600;
    }

    .btn-accent {
      background: linear-gradient(180deg, var(--accent-start), var(--accent-end));
      color: #fff;
    }

    .card {
      background: white;
      border-radius: 18px;
      padding: 25px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
    }
  </style>
</head>

<body>

  <div class="max-w-4xl mx-auto py-10 px-6">

    {{-- Header --}}
    <header class="relative flex justify-between items-center mb-10">
      <div class="font-bold text-2xl text-orange-500">VoteIn</div>

      @php
        $isVote = request()->routeIs('user.vote.*');
      @endphp

      <nav class="absolute left-1/2 -translate-x-1/2 flex gap-6 text-gray-700 text-sm font-medium">
        <a href="{{ route('user.dashboard') }}">Home</a>
        <a href="{{ route('user.vote') }}" class="{{ $isVote ? 'active' : '' }}">Vote</a>
        <a href="{{ route('user.jumlahvote') }}">Jumlah Vote</a>
      </nav>
    </header>

    {{-- Card Detail --}}
    <div class="card border border-gray-100">

      <div class="flex flex-col md:flex-row gap-6 items-center">
        <img
          src="{{ $kandidat->foto ? asset('storage/' . $kandidat->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($kandidat->nama) }}"
          class="w-40 h-40 rounded-full object-cover shadow">

        <div>
          <h2 class="font-bold text-2xl mb-1">{{ $kandidat->nama }}</h2>
          <p class="text-sm text-gray-600 mb-4">Usia {{ $kandidat->usia ?? '-' }} Tahun | Blok
            {{ $kandidat->blok_rumah }}</p>

          <p class="font-semibold text-base">Visi :</p>
          <p class="text-gray-600 mb-3 leading-relaxed">{{ $kandidat->visi }}</p>

          <p class="font-semibold">Misi :</p>
          <ul class="list-decimal ml-6 space-y-1 text-gray-600">
            @foreach(explode("\n", $kandidat->misi) as $misi)
              <li>{{ $misi }}</li>
            @endforeach
          </ul>
        </div>
      </div>

    </div>

    {{-- Button Area --}}
    <div class="flex flex-col items-center mt-8 gap-4">

      {{-- Tombol Kembali --}}
      <a href="{{ route('user.vote') }}"
        class="px-8 py-3 rounded-lg border text-gray-700 hover:bg-gray-100 font-medium">
        Kembali ke Daftar Kandidat
      </a>

      @php
        $hasVoted = DB::table('votes')->where('user_id', session('warga_id'))->exists();
      @endphp

      {{-- Tombol Pilih Kandidat --}}
      @if(!$hasVoted)
        <form action="{{ route('user.vote.submit', $kandidat->id) }}" method="POST">
          @csrf
          <button class="px-10 py-3 rounded-lg btn-accent font-semibold w-full">
            Konfirmasi Pilihan
          </button>
        </form>
      @else
        <div class="px-10 py-3 rounded-lg border border-orange-400 text-orange-600 font-semibold">
          Anda sudah memilih
        </div>
      @endif
    </div>

  </div>

</body>

</html>