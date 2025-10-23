{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
      <div class="bg-white rounded-lg shadow-sm p-4">
        <h2 class="text-lg font-semibold mb-3">Buku Terbaru</h2>
        @if($latestBooks->count())
          <div class="divide-y">
            @foreach($latestBooks as $b)
              <div class="py-3 flex items-center gap-4">
                <div class="w-14 h-16 bg-gray-100 rounded overflow-hidden flex-shrink-0">
                  @if($b->cover_path)
                    <img src="{{ asset($b->cover_path) }}" alt="{{ $b->title }}" class="object-cover h-full w-full">
                  @endif
                </div>
                <div>
                  <a href="{{ route('admin.users.index', $b->id) }}" class="font-medium hover:underline">{{ $b->title }}</a>
                  <div class="text-sm text-gray-600">{{ $b->author }}</div>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <p class="text-gray-600">Belum ada buku terbaru.</p>
        @endif
      </div>
    </div>

    <aside>
      <div class="bg-white rounded-lg shadow-sm p-4">
        <h3 class="text-lg font-semibold mb-3">Kategori</h3>
        <ul class="space-y-2">
          @forelse($categories as $cat)
            <li class="text-sm">{{ $cat->name }} <span class="text-xs text-gray-500">({{ $cat->books_count }})</span></li>
          @empty
            <li class="text-sm text-gray-600">Belum ada kategori</li>
          @endforelse
        </ul>
      </div>
    </aside>
  </div>
</div>
@endsection
