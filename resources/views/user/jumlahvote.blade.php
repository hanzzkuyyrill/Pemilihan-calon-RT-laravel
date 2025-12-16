<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Jumlah Voting</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      font-family: "Poppins";
      background: linear-gradient(180deg, #f7fbff, #eef7ff);
    }

    nav a {
      transition: .22s;
      padding: 6px 10px;
      border-radius: 10px;
      color: #475569;
    }

    nav a.active {
      background: rgba(255, 154, 42, 0.12);
      color: #ff7a00;
      font-weight: 600;
    }

    .podium-card {
      background: white;
      border-radius: 18px;
      padding: 26px 24px;
      width: 260px;
      border: 1px solid #dbe3f0;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      display: flex;
      flex-direction: column;
      align-items: center;
    }
  </style>
</head>

<body>

  <div class="max-w-7xl mx-auto py-10 px-6">

    {{-- NAVBAR GLOBAL --}}
    <header class="relative flex items-center justify-between mb-10">

      {{-- Logo --}}
      <div class="text-orange-500 font-extrabold text-xl">VoteIn</div>

      {{-- Menu Tengah --}}
      @php
      $isDashboard = request()->routeIs('user.dashboard');
      $isVote = request()->routeIs('user.vote') || request()->routeIs('user.vote.*');
      $isJumlah = request()->routeIs('user.jumlahvote');
      @endphp

      <nav class="absolute left-1/2 -translate-x-1/2 flex gap-8 text-sm font-medium text-gray-700">
        <a href="{{ route('user.dashboard') }}" class="{{ $isDashboard ? 'active' : '' }}">Home</a>
        <a href="{{ route('user.vote') }}" class="{{ $isVote ? 'active' : '' }}">Vote</a>
        <a href="{{ route('user.jumlahvote') }}" class="{{ $isJumlah ? 'active' : '' }}">Jumlah Vote</a>
      </nav>

      {{-- User --}}
      <div class="text-right">
        <div class="font-semibold text-slate-900">{{ $warga->nama ?? 'Warga' }}</div>
        <div class="text-xs text-gray-500">{{ $warga->nik ?? '-' }}</div>
      </div>

    </header>


    <h2 class="text-center text-2xl font-bold text-slate-800 mb-4">Hasil Jumlah Voting</h2>

    @if(count($sorted) === 0)
    <p class="text-center text-gray-500 mt-10">Belum ada voting.</p>
    @else
    <div class="flex justify-center items-end gap-6 mt-10 flex-wrap">

      @if(isset($sorted[1]))
      <div class="podium-card mt-10">
        <img src="{{ $sorted[1]['foto'] }}" class="w-24 h-24 rounded-full mb-3 object-cover">
        <div class="font-semibold">{{ $sorted[1]['nama'] }}</div>
        <div class="text-2xl font-bold">{{ $sorted[1]['votes'] }} Suara</div>
      </div>
      @endif

      @if(isset($sorted[0]))
      <div class="podium-card scale-110">
        <img src="{{ $sorted[0]['foto'] }}" class="w-28 h-28 rounded-full mb-3 object-cover">
        <div class="font-semibold">{{ $sorted[0]['nama'] }}</div>
        <div class="text-3xl font-bold">{{ $sorted[0]['votes'] }} Suara</div>
      </div>
      @endif

      @if(isset($sorted[2]))
      <div class="podium-card mt-10">
        <img src="{{ $sorted[2]['foto'] }}" class="w-24 h-24 rounded-full mb-3 object-cover">
        <div class="font-semibold">{{ $sorted[2]['nama'] }}</div>
        <div class="text-2xl font-bold">{{ $sorted[2]['votes'] }} Suara</div>
      </div>
      @endif

    </div>
    @endif

  </div>

</body>

</html>