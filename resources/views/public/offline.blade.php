@extends('layouts.public')

@section('title', 'Offline – Fullpower News')
@section('meta_description', 'Anda sedang offline. Silakan coba lagi.')

@section('content')
  <div class="surface p-6 text-center">
    <div class="text-2xl font-extrabold">Anda sedang offline</div>
    <div class="mt-2 text-sm text-muted">Konten akan tersedia kembali saat koneksi internet pulih.</div>
    <div class="mt-4">
      <x-ui.button onclick="window.location='{{ route('home') }}'">Coba Lagi</x-ui.button>
    </div>
  </div>
@endsection
