<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class OrderController extends Controller
{
    /**
     * Show all orders of logged-in user
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.book')
            ->latest()
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Show detail of specific order
     */
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('items.book')
            ->findOrFail($id);

        return view('user.orders.show', compact('order'));
    }

    public function adminIndex()
    {
        // Hanya user yang punya setidaknya 1 order
        $users = User::has('orders')
            ->withCount('orders')
            ->withSum('orders', 'total_price')
            ->orderBy('orders_count', 'desc')
            ->paginate(15);

        return view('admin.orders.index', compact('users'));
    }

    // Detail user: tampilin orders milik user (paginated)
    public function adminUserShow(User $user)
    {
        // Ambil semua orders (yang tidak dihapus) milik user, eager load items & book
        $orders = Order::with('items.book')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('admin.orders.detailUserTransactions', compact('user', 'orders'));
    }


    public function adminShow($id)
    {
        $order = Order::with('user', 'items.book')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function adminUpdateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed'
        ]);

        $order = Order::findOrFail($id);

        // Cegah perubahan status jika sudah completed
        if ($order->status === 'completed') {
            return redirect()->route('admin.orders.index')
                ->with('error', 'Status order sudah completed dan tidak bisa diubah lagi.');
        }

        $order->update(['status' => $request->status]);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order status updated.');
    }
}
