@extends('layout.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Tambah Buku Baru</h1>

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <x-input label="Judul" name="title" required />
        <x-input label="Penulis" name="author" required />
        <x-input label="ISBN" name="isbn" required />
        <x-input label="Harga" name="price" type="number" required />
        <x-input label="Stok" name="stock" type="number" required />
        <x-textarea label="Deskripsi" name="description" />

        <div>
            <label class="block font-medium mb-1">Kategori</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($categories as $category)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                            class="form-checkbox text-indigo-600">
                        <span class="ml-2">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <x-input label="Cover Buku" name="cover" type="file" />

        <button type="submit"
            class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Simpan</button>
    </form>
</div>
@endsection