{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Users - Admin')

@section('content')
<div class="container mx-auto px-4 py-8">
  <div class="bg-white rounded-lg shadow-sm p-4">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-lg font-semibold">Daftar Pengguna (Role: user)</h2>
      <form method="GET" action="{{ route('admin.users.index') }}">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / email..." class="border rounded px-3 py-1" />
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full table-auto">
        <thead>
          <tr class="text-left text-sm text-gray-600">
            <th class="px-3 py-2">#</th>
            <th class="px-3 py-2">Nama</th>
            <th class="px-3 py-2">Email</th>
            <th class="px-3 py-2">Terdaftar</th>
            <th class="px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $u)
            <tr class="border-t">
              <td class="px-3 py-2">{{ $loop->iteration + ($users->currentPage()-1) * $users->perPage() }}</td>
              <td class="px-3 py-2">{{ $u->name }}</td>
              <td class="px-3 py-2">{{ $u->email }}</td>
              <td class="px-3 py-2 text-sm text-gray-600">{{ $u->created_at->format('Y-m-d') }}</td>
              <td class="px-3 py-2">
                <a href="{{ route('admin.users.show', $u->id) }}" class="text-sm px-2 py-1 border rounded">Detail</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $users->links() }}
    </div>
  </div>
</div>
@endsection
