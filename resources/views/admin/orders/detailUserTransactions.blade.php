@extends('layouts.app')

@section('title', 'User Transactions')

@section('content')
<div class="max-w-7xl mx-auto pt-20 p-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">{{ $user->name }}</h1>
            <p class="text-sm text-gray-600">{{ $user->email }}</p>
            <p class="text-sm text-gray-500 mt-1">Total transaksi: <strong>{{ $user->orders()->count() }}</strong></p>
        </div>

        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline">Kembali ke daftar user</a>
        </div>
    </div>

    <div class="bg-white shadow rounded">
        <table class="w-full border-collapse border border-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border px-4 py-2">Order ID</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Total</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Items</th>
                    <th class="border px-4 py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td class="border px-4 py-2">{{ $order->id }}</td>
                    <td class="border px-4 py-2">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td class="border px-4 py-2">Rp {{ number_format($order->total_price,0,',','.') }}</td>
                    <td class="border px-4 py-2">
                        <span class="px-2 py-1 rounded text-white 
                            @if($order->status === 'pending') bg-yellow-500 
                            @elseif($order->status === 'processed') bg-blue-500
                            @elseif($order->status === 'shipped') bg-purple-500
                            @else bg-green-600 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="border px-4 py-2">
                        <ul class="list-disc pl-5">
                            @foreach ($order->items as $item)
                            <li class="text-sm">{{ $item->book->title ?? '—' }} × {{ $item->quantity }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-blue-600 hover:underline">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-4 py-6 text-center text-gray-500">User belum melakukan transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection