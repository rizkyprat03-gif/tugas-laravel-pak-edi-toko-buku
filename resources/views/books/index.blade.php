@extends('app')

@section('title', 'Daftar Buku')

@section('content')
<style>
  @keyframes slideDownDark {
    0% {
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      background-color: #1f2937;
    }
    60% {
      background-color: #1f2937;
      opacity: 0.3;
    }
    100% {
      opacity: 1;
      max-height: 500px;
      overflow: visible;
      background-color: #eef2ff;
    }
  }

  .book-detail:not(.hidden) {
    animation: slideDownDark 0.5s ease-out;
  }

  .arrow {
    display: inline-block;
    transition: transform 0.3s ease;
  }

  .arrow.rotated {
    transform: rotate(90deg);
  }

  /* Styling untuk kolom judul agar tidak wrap terlalu cepat */
  td:nth-child(2) {
    min-width: 250px;
    word-wrap: break-word;
  }
</style>

<div class="bg-white rounded-xl shadow-lg p-8">

  <!-- Header halaman -->
  <div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-bold text-gray-800">📚 Daftar Buku</h1>
    <a href="{{ route('books.create') }}"
       class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold
              hover:bg-indigo-700 transition-colors duration-200 active:scale-95">
      + Tambah Buku
    </a>
  </div>

  <!-- Tabel buku -->
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-100 text-left">
        <tr>
          <th class="px-6 py-4 font-semibold text-gray-700 w-12"></th>
          <th class="px-6 py-4 font-semibold text-gray-700">Judul</th>
          <th class="px-6 py-4 font-semibold text-gray-700">Penulis</th>
          <th class="px-6 py-4 font-semibold text-gray-700">ISBN</th>
          <th class="px-6 py-4 font-semibold text-gray-700">Harga</th>
          <th class="px-6 py-4 font-semibold text-gray-700">Stok</th>
          <th class="px-6 py-4 font-semibold text-gray-700 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">

        @forelse ($books as $book)
        <!-- Main Row -->
        <tr class="hover:bg-gray-50 transition-colors book-row" data-book-id="{{ $book->id }}">
          <td class="px-6 py-4">
            <button type="button" 
                    class="toggle-expand w-10 h-10 flex items-center justify-center 
                           rounded-lg border-2 border-indigo-200 text-indigo-600 
                           hover:bg-indigo-50 hover:border-indigo-500 
                           active:scale-95 transition-all duration-200"
                    data-book-id="{{ $book->id }}"
                    title="Klik untuk melihat deskripsi">
              <span class="arrow text-lg">▶</span>
            </button>
          </td>
          <td class="px-6 py-4 font-semibold text-gray-800 min-w-[250px]">{{ $book->title }}</td>
          <td class="px-6 py-4 text-gray-600">{{ $book->author }}</td>
          <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $book->isbn }}</td>
          <td class="px-6 py-4 font-semibold text-gray-800">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
          <td class="px-6 py-4 text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                         @if($book->stock > 5) bg-green-100 text-green-700 @elseif($book->stock > 0) bg-yellow-100 text-yellow-700 @else bg-red-100 text-red-700 @endif">
              {{ $book->stock }} unit
            </span>
          </td>
          <td class="px-6 py-4">
            <div class="flex gap-2 justify-center">
              <!-- Tombol Edit -->
              <a href="{{ route('books.edit', $book) }}"
                 class="inline-flex items-center gap-1 bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-200">
                ✏️ Edit
              </a>

              <!-- Form Hapus -->
              <form action="{{ route('books.destroy', $book) }}"
                    method="POST"
                    class="inline"
                    onsubmit="return confirm('Yakin hapus buku &quot;{{ $book->title }}&quot;?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center gap-1 bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded-lg text-xs font-semibold transition-colors duration-200">
                  🗑️ Hapus
                </button>
              </form>
            </div>
          </td>
        </tr>

        <!-- Detail Row (Expand) - Hanya Deskripsi -->
        <tr class="book-detail hidden" data-book-id="{{ $book->id }}">
          <td colspan="7" class="px-6 py-4 bg-indigo-50 border-t-2 border-indigo-200">
            <div class="max-w-4xl">
              <div class="bg-white p-5 rounded-lg border-l-4 border-indigo-500 shadow-sm">
                <p class="text-sm font-bold text-indigo-700 uppercase tracking-wider mb-3">📝 Deskripsi</p>
                @if($book->description)
                  <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                @else
                  <p class="text-gray-400 italic">Tidak ada deskripsi</p>
                @endif
              </div>
            </div>
          </td>
        </tr>

        @empty
        <tr>
          <td colspan="7" class="px-6 py-12 text-center">
            <div class="text-gray-400">
              <p class="text-lg mb-2">📭 Belum ada buku</p>
              <a href="{{ route('books.create') }}"
                 class="text-indigo-600 font-semibold hover:underline">
                Tambah buku sekarang →
              </a>
            </div>
          </td>
        </tr>
        @endforelse

      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <div class="mt-8">
    {{ $books->links() }}
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.toggle-expand');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const bookId = this.getAttribute('data-book-id');
            const detailRow = document.querySelector(`.book-detail[data-book-id="${bookId}"]`);
            const arrow = this.querySelector('.arrow');
            
            if (detailRow) {
                const isHidden = detailRow.classList.contains('hidden');
                detailRow.classList.toggle('hidden');
                arrow.classList.toggle('rotated', !isHidden);
            }
        });
    });
});
</script>

@endsection