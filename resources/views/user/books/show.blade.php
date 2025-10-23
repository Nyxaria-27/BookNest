@extends('layout.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="grid md:grid-cols-3 gap-6">
        <div>
            @if($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}"
                    class="rounded shadow w-full">
            @else
                <div class="bg-gray-200 h-64 flex items-center justify-center text-gray-500">No Cover</div>
            @endif
        </div>
        <div class="md:col-span-2">
            <h1 class="text-3xl font-bold mb-2">{{ $book->title }}</h1>
            <p class="text-gray-600 mb-1">Penulis: <strong>{{ $book->author }}</strong></p>
            <p class="text-gray-600 mb-1">ISBN: {{ $book->isbn }}</p>
            <p class="text-gray-600 mb-1">Harga: Rp{{ number_format($book->price, 0, ',', '.') }}</p>
            <p class="text-gray-600 mb-4">Stok: {{ $book->stock }}</p>
            <div class="mb-4">
                <span class="font-semibold">Kategori:</span>
                @foreach($book->categories as $cat)
                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $cat->name }}</span>
                @endforeach
            </div>
            <p class="text-gray-700">{{ $book->description }}</p>
        </div>
    </div>

    @if($relatedBooks->count())
    <div class="mt-10">
        <h2 class="text-xl font-semibold mb-4">Buku Terkait</h2>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($relatedBooks as $related)
                <a href="{{ route('books.show', $related->id) }}" class="block bg-white shadow rounded overflow-hidden hover:shadow-lg transition">
                    @if($related->cover)
                        <img src="{{ asset('storage/' . $related->cover) }}" alt="{{ $related->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-4">
                        <h3 class="text-lg font-bold">{{ $related->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $related->author }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection