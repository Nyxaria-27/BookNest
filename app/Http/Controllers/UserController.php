<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\About;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function welcome()
    {
        $books = Book::latest()->take(8)->get();
        $about = About::first();

        return view('welcome', compact('books', 'about'));
    }

    public function index(Request $request)
    {
        $query = Book::query();

        // Filter by category
        if ($request->has('category') && $request->category != null) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // Search by title / author / isbn
        if ($request->has('search') && $request->search != null) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%')
                    ->orWhere('isbn', 'like', '%' . $search . '%');
            });
        }

        // Sorting
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'newest':
                    $query->latest();
                    break;
                case 'oldest':
                    $query->oldest();
                    break;
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
            }
        }

        // Get data with pagination
        $books = $query->paginate(9)->withQueryString();

        // Ambil semua kategori untuk dropdown/filter
        $categories = Category::withCount('books')->get();

        return view('user.dashboard', compact('books', 'categories'));
    }

    public function show($id)
    {
        $book = Book::with('categories')->findOrFail($id);
        return view('user.show', compact('book'));
    }

    public function admin()
    {
        return view('admin.dashboard', [
            'booksCount'      => Book::count(),
            'categoriesCount' => Category::count(),
            'usersCount'      => User::count(),
            'ordersCount'     => Order::count(),
            'latestBooks'     => Book::with('categories')->latest()->take(5)->get(),
            'categories'      => Category::withCount('books')->get(),
        ]);
    }

    public function adminIndex()
    {
        $users = User::withCount('orders')
                     ->orderBy('orders_count', 'desc')
                     ->paginate(15);
        return view('admin.users.index', compact('users'));
    }
}
