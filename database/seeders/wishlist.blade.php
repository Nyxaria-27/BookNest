@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">My Wishlist</h1>
    <div class="grid grid-cols-4 gap-6">
        @forelse($books as $book)
        <div class="p-4 border rounded shadow">
            <h2 class="font-semibold">{{ $book->title }}</h2>
            <p class="text-sm">{{ $book->author }}</p>
            <a href="{{ route('user.books.show', $book->id) }}" class="text-blue-500 text-sm">View Details</a>
        </div>
        @empty
        <p>No books in wishlist.</p>
        @endforelse
    </div>
</div>
@endsection