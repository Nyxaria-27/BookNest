{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard - Buku')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="flex flex-col lg:flex-row gap-6">
    {{-- Sidebar (kategori + filter) --}}
    <aside class="w-full lg:w-72 bg-white shadow-sm rounded-lg p-4">
      <h3 class="text-lg font-semibold mb-3">Filter & Kategori</h3>

      {{-- Search form --}}
      <form method="GET" action="{{ route('user.dashboard') }}" class="space-y-3">
        <div>
          <label for="search" class="sr-only">Cari</label>
          <input
            id="search"
            name="search"
            value="{{ request('search') }}"
            type="text"
            placeholder="Cari judul, penulis, atau ISBN..."
            class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
          />
        </div>

        <div>
          <label for="category" class="block text-sm font-medium mb-1">Kategori</label>
          <select id="category" name="category" class="w-full border rounded-md px-3 py-2">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }} ({{ $cat->books_count }})
              </option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="sort" class="block text-sm font-medium mb-1">Urutkan</label>
          <select id="sort" name="sort" class="w-full border rounded-md px-3 py-2">
            <option value="">Default</option>
            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
          </select>
        </div>

        <div class="flex gap-2">
          <button type="submit" class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md shadow-sm hover:bg-indigo-700">Terapkan</button>
          <a href="{{ route('user.dashboard') }}" class="px-4 py-2 border rounded-md text-sm flex items-center justify-center">Reset</a>
        </div>
      </form>
    </aside>

    {{-- Main content: grid buku --}}
    <main class="flex-1">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Katalog Buku</h1>
        <div class="text-sm text-gray-600">Menampilkan <strong>{{ $books->total() }}</strong> hasil</div>
      </div>

      @if($books->count())
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($books as $book)
        <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col">
          <div class="h-44 w-full bg-gray-100 flex items-center justify-center">
            @if($book->cover_path)
              <img src="{{ asset($book->cover_path) }}" alt="{{ $book->title }}" class="object-cover h-full w-full">
            @else
              <div class="text-gray-400 text-sm">No cover</div>
            @endif
          </div>

          <div class="p-4 flex-1 flex flex-col">
            <div class="mb-2">
              <h2 class="font-semibold text-lg leading-tight truncate">{{ $book->title }}</h2>
              <p class="text-sm text-gray-600 truncate">{{ $book->author }}</p>
            </div>

            <div class="mt-auto">
              <div class="flex items-center justify-between mb-3">
                <div class="text-sm text-gray-700 font-medium">
                  @if(!is_null($book->price))
                    Rp {{ number_format($book->price, 0, ',', '.') }}
                  @else
                    -
                  @endif
                </div>
                <div class="text-xs px-2 py-1 bg-gray-100 rounded-full text-gray-600">
                  {{ $book->categories->pluck('name')->join(', ') ?: 'Tanpa Kategori' }}
                </div>
              </div>

              <div class="flex gap-2">
                <a href="{{ route('user.show', $book->id) }}" class="flex-1 inline-block text-center px-3 py-2 border rounded-md hover:bg-gray-50">Detail</a>
                <form action="{{ route('cart.add', $book->id) }}" method="POST" class="w-28">
                  @csrf
                  <button type="submit" class="w-full bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700">Tambah</button>
                </form>
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      {{-- Pagination --}}
      <div class="mt-6">
        {{ $books->links() }}
      </div>

      @else
        <div class="bg-white shadow-sm rounded-lg p-6 text-center">
          <p class="text-gray-600">Tidak ada buku ditemukan untuk kriteria pencarian Anda.</p>
          <a href="{{ route('user.dashboard') }}" class="mt-4 inline-block px-4 py-2 border rounded-md">Kembali ke Semua Buku</a>
        </div>
      @endif
    </main>
  </div>
</div>
@endsection
