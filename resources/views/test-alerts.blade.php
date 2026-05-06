@extends('app')

@section('content')
<div class="py-8">
  <h1 class="text-3xl font-bold mb-8">📋 Testing Komponen Alert</h1>

  <!-- Manual Testing Alerts -->
  <div class="space-y-4">
    <x-alert type="success" message="✅ Buku berhasil disimpan!" />
    <x-alert type="error" message="❌ Terjadi kesalahan." />
    <x-alert type="warning" message="⚠️ Stok hampir habis!" />
    <x-alert type="info" message="ℹ️ ISBN harus 13 digit." />
  </div>

  <div class="mt-12 p-6 bg-gray-100 rounded-lg">
    <h2 class="text-xl font-bold mb-4">Cara Menggunakan:</h2>
    <pre class="bg-gray-800 text-white p-4 rounded overflow-x-auto text-sm">
&lt;x-alert type="success" message="Buku berhasil disimpan!" /&gt;
&lt;x-alert type="error" message="Terjadi kesalahan." /&gt;
&lt;x-alert type="warning" message="Stok hampir habis!" /&gt;
&lt;x-alert type="info" message="ISBN harus 13 digit." /&gt;
    </pre>
  </div>

  <div class="mt-8">
    <a href="{{ route('books.index') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
      ← Kembali ke Daftar Buku
    </a>
  </div>
</div>
@endsection
