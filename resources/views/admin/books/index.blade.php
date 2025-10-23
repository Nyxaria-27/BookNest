@extends('layout.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <h1 class="text-2xl font-bold mb-6">Daftar Buku</h1>

    <form method="GET" class="mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
            class="w-full md:w-1/3 px-4 py-2 border rounded shadow-sm focus:outline-none focus:ring"
            placeholder="Cari judul, penulis, atau ISBN...">
    </form>

    @if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penulis</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($books as $book)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $book->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $book->author }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @foreach($book->categories as $cat)
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">{{ $cat->name }}</span>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $book->stock }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="text-indigo-600 hover:underline">Edit</a>
                        <!-- Trigger -->
                        <button type="button" onclick="document.getElementById('confirm-{{ $book->id }}').classList.remove('hidden')"
                            class="text-red-600 hover:underline">Hapus</button>

                        <!-- Modal -->
                        <div id="confirm-{{ $book->id }}" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
                            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                                <h2 class="text-xl font-semibold mb-4">Konfirmasi Hapus</h2>
                                <p class="mb-4">Yakin ingin menghapus buku <strong>{{ $book->title }}</strong>? Tindakan ini tidak bisa dibatalkan.</p>
                                <div class="flex justify-end space-x-2">
                                    <button onclick="document.getElementById('confirm-{{ $book->id }}').classList.add('hidden')"
                                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</button>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $books->links() }}
    </div>
</div>
@endsection