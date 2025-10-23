@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')

<div class="min-h-screen bg-gradient-to-b from-slate-50 to-slate-100 pt-24 pb-12">
  <div class="max-w-7xl mx-auto px-6">

    <!-- HERO -->
    <div class="mb-8">
      <div class="bg-white/90 rounded-2xl shadow-md p-6 flex flex-col lg:flex-row items-start gap-6">
        <div class="flex-1">
          <h1 class="text-3xl lg:text-4xl font-extrabold text-slate-800">Halo, Admin ✨</h1>
          <p class="mt-2 text-slate-600">Ini halaman kontrol ringan untuk mengelola koleksi buku dan kategori. Data statistik besar telah dihapus untuk performa.</p>

          <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 rounded-lg px-4 py-2 bg-gradient-to-r from-amber-300 to-amber-400 text-slate-900 font-semibold shadow-sm hover:scale-[1.01] transition-transform">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
              Tambah Buku Baru
            </a>

            <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 rounded-lg px-4 py-2 bg-slate-100 text-slate-800 border border-slate-200 hover:bg-slate-50">
              Lihat Semua Buku
            </a>

            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 rounded-lg px-4 py-2 bg-emerald-100 text-emerald-800 border border-emerald-200 hover:bg-emerald-50">
              Kelola Kategori
            </a>
          </div>
        </div>

        <div class="w-full lg:w-72">
          <div class="rounded-xl p-4 bg-gradient-to-tr from-slate-50 to-white border border-white/40 shadow-sm">
            <h3 class="text-lg font-semibold text-slate-700">Tip Singkat</h3>
            <p class="mt-2 text-sm text-slate-600">Halaman ini sengaja ringan — menampilkan contoh buku terbaru dan daftar kategori. Untuk statistik penuh, gunakan laporan terpisah agar tidak membebani server saat login.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- MAIN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

      <!-- Latest Books (cards) -->
      <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
          <div class="p-6 border-b">
            <h2 class="text-2xl font-bold text-slate-800">Buku Terbaru</h2>
            <p class="text-sm text-slate-500 mt-1">5 buku yang baru ditambahkan</p>
          </div>

          <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              @forelse($latestBooks as $book)
              <div class="flex gap-4 items-center p-4 bg-slate-50/50 rounded-xl border border-white/30 hover:shadow-lg transition">
                <div class="w-20 h-28 rounded-md overflow-hidden bg-gray-100 flex-shrink-0">
                  @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                  @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                  @endif
                </div>

                <div class="flex-1">
                  <h3 class="font-semibold text-slate-800 line-clamp-2">{{ $book->title }}</h3>
                  <p class="text-sm text-slate-500 mt-1">Penulis: <span class="text-slate-700">{{ $book->author }}</span></p>

                  <div class="mt-3 flex items-center justify-between">
                    <div class="flex flex-wrap gap-2">
                      @foreach($book->categories as $cat)
                        <span class="text-xs px-2 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-100">{{ $cat->name }}</span>
                      @endforeach
                    </div>

                    <div class="text-sm font-medium text-slate-800">
                      @if($book->price)
                        Rp{{ number_format($book->price, 0, ',', '.') }}
                      @else
                        Gratis
                      @endif
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="p-4 text-slate-600">Belum ada buku terbaru.</div>
              @endforelse
            </div>

            <div class="mt-6 flex justify-end">
              <a href="{{ route('admin.books.index') }}" class="text-sm font-medium text-amber-600 hover:underline">Lihat semua buku →</a>
            </div>
          </div>
        </div>

        <!-- Optional other content block -->
        <div class="bg-white rounded-2xl shadow-md p-6">
          <h3 class="text-lg font-semibold text-slate-800">Catatan Admin</h3>
          <p class="mt-2 text-slate-600 text-sm">Gunakan halaman manajemen untuk mengunggah cover berukuran rasio 3:4 agar tampilan kartu konsisten. Untuk performa, hindari query count saat halaman login.</p>
        </div>
      </div>

      <!-- Sidebar: Categories & Quick Actions -->
      <aside class="space-y-6">
        <!-- Categories -->
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
          <div class="p-6 border-b">
            <h3 class="text-xl font-bold text-slate-800">Kategori Buku</h3>
            <p class="text-sm text-slate-500 mt-1">Daftar genre yang tersedia</p>
          </div>

          <div class="p-6">
            <div class="flex flex-wrap gap-3">
              @foreach($categories as $category)
                <a href="{{ route('admin.books.index', ['category' => $category->id]) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg border border-slate-100 hover:shadow-sm transition">
                  <span class="text-sm font-medium text-slate-700">{{ $category->name }}</span>
                  <span class="ml-2 text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $category->books_count ?? 0 }}</span>
                </a>
              @endforeach
            </div>

            <div class="mt-4">
              <a href="{{ route('admin.categories.index') }}" class="block text-center text-sm font-semibold py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Kelola Kategori</a>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-2xl shadow-md p-6">
          <h4 class="text-lg font-semibold text-slate-800">Tindakan Cepat</h4>
          <div class="mt-4 space-y-3">
            <a href="{{ route('admin.books.create') }}" class="block w-full text-left px-4 py-3 rounded-lg bg-amber-50 border border-amber-100">➕ Tambah Buku</a>
            <a href="{{ route('admin.users.index') }}" class="block w-full text-left px-4 py-3 rounded-lg bg-violet-50 border border-violet-100">👥 Kelola Pengguna</a>
            <a href="{{ route('admin.orders.index') }}" class="block w-full text-left px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-100">📦 Lihat Pesanan</a>
          </div>
        </div>
      </aside>

    </div>
  </div>
</div>

@endsection
