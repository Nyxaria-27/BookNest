@extends('layouts.app')

@section('title', 'Welcome — BookNest')

@section('content')
<main class="min-h-screen bg-slate-50 py-16">
    <div class="max-w-6xl mx-auto px-6">

        <!-- HERO: simple split layout with accent -->
        <section class="grid md:grid-cols-2 gap-8 items-center mb-12">
            <div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 leading-tight">Selamat datang di BookNest</h1>
                <p class="mt-4 text-slate-600 text-lg max-w-xl">
                    Jelajahi koleksi, temukan rekomendasi, dan kelola katalog Anda dengan antarmuka yang ringan.
                </p>

                <div class="mt-6 flex gap-3">
                    <a href="{{ route('user.dashboard') ?? '/dashboard' }}" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-3 rounded-lg shadow-sm hover:shadow-md transition">
                        Mulai Menjelajah
                    </a>

                    <a href="{{ route('login') ?? '/login' }}" class="inline-flex items-center gap-2 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-lg bg-white hover:bg-emerald-50 transition">
                        Masuk
                    </a>
                </div>
            </div>

            <div class="flex justify-center">
                <div class="w-full max-w-sm bg-white rounded-2xl shadow-md p-6">
                    <div class="h-44 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-xl mb-4 flex items-center justify-between p-4">
                        <div>
                            <div class="text-xs text-emerald-800 font-semibold flex items-center gap-1">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a8 8 0 100 16 8 8 0 000-16zM9 9V5h2v4H9zm0 2h2v4H9v-4z" />
                                </svg>
                                Katalog Buku
                            </div>
                            <div class="text-lg font-bold text-slate-900">Tersedia berbagai jenis buku dengan lengkap</div>
                        </div>
                        <img src="img-hero.jpg" alt="Book Icon" class="w-12 h-12">
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('user.dashboard') ?? '/dashboard' }}" class="flex-1 text-center py-2 rounded-md bg-emerald-50 border border-emerald-100">Lihat Koleksi</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- KATALOG PREVIEW -->
        <section class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-slate-800">Katalog Singkat</h2>
                <a href="{{ route('user.dashboard') ?? '/dashboard' }}" class="text-sm text-emerald-600 hover:underline">Lihat Semua</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-5">
                @if(isset($books) && $books->count())
                @foreach($books as $book)
                <article class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition">
                    <a href="{{ route('books.show', $book->id) }}">
                        <div class="h-40 bg-gray-100 flex items-center justify-center overflow-hidden">
                            @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                            @else
                            <div class="text-slate-400 text-xs">No cover</div>
                            @endif
                        </div>
                        <div class="p-3">
                            <h3 class="text-sm font-semibold text-slate-800 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1">By {{ $book->author }}</p>
                        </div>
                    </a>
                </article>
                @endforeach
                @else
                <div class="col-span-full text-center py-12 bg-white rounded-lg shadow-sm text-slate-500">
                    Katalog kosong — silakan kunjungi panel admin untuk menambah buku.
                </div>
                @endif
            </div>
        </section>

        <!-- DYNAMIC ABOUT US (editable via Admin CRUD) -->
        <section class="mb-16">
            <div class="bg-white rounded-2xl shadow p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <!-- <h3 class="text-xl font-bold text-slate-800">
                            {{ $about->title ?? 'Tentang Kami' }}
                        </h3> -->
                        <h3 class="text-xl font-bold text-slate-800">
                            {{ 'Tentang Kami' }}
                        </h3>
                        <p class="text-sm text-slate-500 mt-1">Informasi singkat yang dapat diedit oleh admin.</p>
                    </div>

                    <div>
                        @auth
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.about.edit') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-md">Edit Sekarang</a>
                        @else
                        <a href="{{ route('user.contact.index') ?? '/contact' }}" class="px-4 py-2 border border-slate-200 rounded-md">Hubungi Admin</a>
                        @endif
                        @endauth
                    </div>
                </div>

                <div class="mt-6 mb-4">
                    <img src="{{ asset('storage/' . $about->image) }}" alt="About Image" class="w-full max-h-96 object-cover rounded-xl">
                    <!-- <img src="{{ asset('Gramedia.jpg') }}" alt="About Image" class="w-full h-100 object-cover rounded-xl"> -->
                </div>

                <div class="prose max-w-none text-slate-700">
                    {!! $about->content ?? '<p>BookNest hadir untuk menghubungkan pembaca dengan buku terbaik.</p>' !!}
                </div>
            </div>
        </section>


        <!-- SIMPLE CTA -->
        <section class="py-6 px-6 rounded-lg bg-gradient-to-r from-emerald-50 to-indigo-50 border-l-4 border-emerald-600">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <div class="text-slate-700 font-semibold">Ingin menambahkan cerita atau deskripsi?</div>
                    <div class="text-sm text-slate-500">Admin dapat mengubah bagian About melalui panel CRUD.</div>
                </div>
                <div class="flex gap-3">
                    @can('manage-about')
                    <a href="{{ route('admin.about.edit') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-md">Edit Sekarang</a>
                    @else
                    <a href="{{ route('user.contact.index') ?? '/contact' }}" class="px-4 py-2 border border-slate-200 rounded-md">Hubungi Admin</a>
                    @endcan
                </div>
            </div>
        </section>

    </div>
</main>
@endsection