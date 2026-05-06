@extends('app')

@section('title', 'Tambah Buku')

@section('content')
<div class="max-w-2xl mx-auto">
  <div class="bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-2xl font-bold mb-8 text-gray-800">Tambah Buku Baru</h1>

    <!-- Form tambah buku -->
    <form action="{{ route('books.store') }}"
          method="POST"
          class="space-y-6">

      @csrf

      <!-- Field: Judul -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Buku</label>
        <input type="text" 
               name="title" 
               placeholder="Masukkan judul buku..."
               value="{{ old('title') }}"
               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg 
                      focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                      transition-colors duration-200
                      @error('title') border-red-400 bg-red-50 @enderror">
        @error('title')
          <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
            <span>⚠️</span> {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Field: Penulis -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Penulis</label>
        <input type="text" 
               name="author" 
               placeholder="Nama penulis..."
               value="{{ old('author') }}"
               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg 
                      focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                      transition-colors duration-200
                      @error('author') border-red-400 bg-red-50 @enderror">
        @error('author')
          <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
            <span>⚠️</span> {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Field: ISBN dan Harga (2 kolom) -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">ISBN</label>
          <input type="text" 
                 name="isbn" 
                 placeholder="978-..."
                 value="{{ old('isbn') }}"
                 class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg 
                        focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                        transition-colors duration-200
                        @error('isbn') border-red-400 bg-red-50 @enderror">
          @error('isbn')
            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
              <span>⚠️</span> {{ $message }}
            </p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp)</label>
          <input type="number" 
                 name="price" 
                 placeholder="0"
                 value="{{ old('price') }}"
                 class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg 
                        focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                        transition-colors duration-200
                        @error('price') border-red-400 bg-red-50 @enderror">
          @error('price')
            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
              <span>⚠️</span> {{ $message }}
            </p>
          @enderror
        </div>
      </div>

      <!-- Field: Stok -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Stok</label>
        <input type="number" 
               name="stock" 
               placeholder="0"
               value="{{ old('stock', 0) }}" 
               min="0"
               class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg 
                      focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                      transition-colors duration-200
                      @error('stock') border-red-400 bg-red-50 @enderror">
        @error('stock')
          <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
            <span>⚠️</span> {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Field: Deskripsi -->
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">
          Deskripsi 
          <span class="font-normal text-gray-400">(opsional)</span>
        </label>
        <textarea name="description" 
                  rows="4"
                  placeholder="Deskripsi lengkap tentang buku..."
                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg 
                         focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200
                         transition-colors duration-200 resize-none
                         @error('description') border-red-400 bg-red-50 @enderror">{{ old('description') }}</textarea>
        @error('description')
          <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
            <span>⚠️</span> {{ $message }}
          </p>
        @enderror
      </div>

      <!-- Tombol Action -->
      <div class="flex gap-3 pt-6">
        <button type="submit"
                class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold
                       hover:bg-indigo-700 transition-colors duration-200
                       active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed">
          Simpan Buku
        </button>
        <a href="{{ route('books.index') }}"
           class="border-2 border-gray-300 text-gray-700 px-8 py-3 rounded-lg font-semibold
                  hover:bg-gray-50 transition-colors duration-200">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection