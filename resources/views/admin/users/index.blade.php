@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<div class="max-w-7xl mx-auto pt-20 p-6">
    <h1 class="text-2xl font-bold mb-6">Registered Users</h1>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 border-b">#</th>
                    <th class="px-6 py-3 border-b">Name</th>
                    <th class="px-6 py-3 border-b">Email</th>
                    <th class="px-6 py-3 border-b">Created At</th>
                    <th class="px-4 py-3 border-b">Transactions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($users as $index => $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $loop->iteration + ($users->currentPage()-1)*$users->perPage() }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="border px-4 py-2 text-center">
                        <span class="inline-block px-2 py-1 rounded-full text-sm bg-gray-200">
                            {{ $user->orders_count }}
                        </span>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="border px-4 py-6 text-center text-gray-500">Belum ada user.</td>
                </tr>
                @endforelse
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection