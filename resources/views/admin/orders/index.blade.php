@extends('layouts.app')

@section('title', 'Users - Transactions')

@section('content')
<div class="max-w-7xl mx-auto pt-20 p-6">
    <h1 class="text-2xl font-bold mb-6">Users & Transaction Counts</h1>

    <table class="w-full border-collapse border border-gray-300 text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">#</th>
                <th class="border px-4 py-2">User</th>
                <th class="border px-4 py-2">Email</th>
                <th class="border px-4 py-2">Transactions</th>
                <th class="border px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2">{{ $loop->iteration + ($users->currentPage()-1) * $users->perPage() }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('admin.orders.userIndex', $user->id) }}" class="text-blue-600 hover:underline">
                        {{ $user->name }}
                    </a>
                </td>
                <td class="border px-4 py-2 text-sm text-gray-600">{{ $user->email }}</td>
                <td class="border px-4 py-2 text-center">
                    <span class="inline-block px-2 py-1 rounded-full text-sm bg-gray-200">
                        {{ $user->orders_count }}
                    </span>
                </td>
                <td class="border px-4 py-2">
                    <a href="{{ route('admin.orders.userIndex', $user->id) }}" class="text-indigo-600 hover:underline">Lihat transaksi</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-6">Tidak ada user yang melakukan transaksi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection