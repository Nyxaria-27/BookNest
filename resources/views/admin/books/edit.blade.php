@extends('layout.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Edit Buku: {{ $book->title }}</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Judul</label>
            <input type="text" name="title" value="{{ old('title', $book->title) }}"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring" required>
        </div>

        <div>
            <label class="block font-medium mb-1">Penulis</label>
            <input type="text" name="author" value="{{ old('author', $book->author) }}"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring" required>
        </div>

        <div>
            <label class="block font-medium mb-1">ISBN</label>
            <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Harga</label>
                <input type="number" name="price" value="{{ old('price', $book->price) }}"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring" required>
            </div>
            <div>
                <label class="block font-medium mb-1">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $book->stock) }}"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring" required>
            </div>
        </div>

        <div>
            <label class="block font-medium mb-1">Deskripsi</label>
            <textarea name="description" rows="4"
                class="w-full px-4 py-2 border rounded focus:outline-none focus:ring">{{ old('description', $book->description) }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-1">Kategori</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($categories as $category)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}"
                            class="form-checkbox text-indigo-600"
                            {{ in_array($category->id, old('categories', $book->categories->pluck('id')->toArray())) ? 'checked' : '' }}>
                        <span class="ml-2">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block font-medium mb-1">Cover Buku</label>
            @if($book->cover)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" class="h-32 rounded shadow">
                </div>
            @endif
            <input type="file" name="cover" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring">
            <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti cover.</p>
        </div>

        <div class="pt-4">
            <button type="submit"
                class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Update Buku</button>
            <a href="{{ route('admin.books.index') }}"
                class="ml-2 text-gray-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection