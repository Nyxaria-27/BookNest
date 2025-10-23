<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Book Store')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">

</head>

<body class="bg-white text-gray-800 relative">
    <!-- Navbar -->
    <header class="w-full sticky text-white bg-black/50 backdrop-blur-md 
                shadow-md shadow-gray-700 absolute top-0 z-50 ">
        <div class="h-full w-full flex justify-center">
            <div class="bg-slate-200  absolute bottom-0 h-[2px] w-[90vw]"></div>
        </div>
        <div class=" max-w-7xl mx-auto py-4 flex items-center justify-between">
            <!-- Left: Logo -->
            <div class="flex items-center space-x-2 rounded-3xl border-2 border-black px-3 ">
                <a href="/" class="text-2xl font-bold ">
                    BookNest
                    ✨

                </a>
            </div>

            <!-- Center: Menu -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium ">


                @auth
                <!-- Auth -->

                @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="hover:text-pink-600">Dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="hover:text-pink-600">Account</a>
                <a href="{{ route('admin.books.index') }}" class="hover:text-pink-600">Books</a>
                <a href="{{ route('admin.categories.index') }}" class="hover:text-pink-600">Category</a>
                <a href="{{ route(name: 'admin.orders.index') }}" class="hover:text-pink-600">Order</a>
                <a href="{{ route(name: 'admin.contacts.index') }}" class="hover:text-pink-600">Contact</a>
                <a href="{{ route(name: 'admin.about.edit') }}" class="hover:text-pink-600">Edit-About</a>
                @else
                <a href="{{ route('user.dashboard') }}" class="hover:text-pink-600">Dashboard</a>

                <a href="{{ route('user.cart.index') }}" class="hover:text-pink-600">Cart</a>
                <a href="{{ route('user.orders.index') }}" class="hover:text-pink-600">Order</a>
                <a href="{{ route('user.contact.index') }}" class="hover:text-pink-600">Contact</a>
                @endif

                @endauth
                <a href="{{ route('welcome') }}" class="hover:text-pink-600">About us</a>

            </nav>

            <!-- Right: Search + Auth -->
            <div class="flex items-center space-x-4">
                <!-- Search -->


                <!-- Auth -->
                @auth
                {{-- Notification dropdown --}}
                <div class="relative mr-3" x-data="{ open: false }">
                    <button id="notif-toggle" @click="open = !open" class="relative">
                        <!-- bell icon -->
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118.6 14.6V11a6 6 0 10-12 0v3.6c0 .538-.214 1.055-.595 1.445L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span id="notif-count" class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-1">
                            {{ auth()->user() ? auth()->user()->unreadNotifications()->count() : 0 }}
                        </span>
                    </button>

                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-96 max-h-96 overflow-auto bg-white text-black rounded shadow-lg z-50" style="display:none;">
                        <div class="p-3">
                            <div class="flex justify-between items-center mb-2">
                                <strong>Notifications</strong>
                                <button id="mark-all-read" class="text-xs text-blue-600">Mark all read</button>
                            </div>
                            <ul id="notif-items" class="space-y-2">
                                @foreach(auth()->user()->notifications()->latest()->take(10)->get() as $n)
                                <li data-id="{{ $n->id }}" class="p-2 rounded {{ $n->read_at ? 'bg-white' : 'bg-gray-100' }}">
                                    @if($n->data['type'] === 'new_contact')
                                    <div class="text-sm font-medium">Pesan baru dari user #{{ $n->data['user_id'] }}</div>
                                    <div class="text-xs text-gray-600">{{ $n->data['subject'] ?? '-' }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($n->data['message'], 80) }}</div>
                                    @elseif($n->data['type'] === 'admin_reply')
                                    <div class="text-sm font-medium">Balasan dari admin</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ \Illuminate\Support\Str::limit($n->data['reply'] ?? '', 120) }}</div>
                                    @endif
                                    <div class="text-xs text-gray-400 mt-1">{{ \Carbon\Carbon::parse($n->created_at)->diffForHumans() }}</div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- end notif --}}

                <div class="relative group ">
                    <button class="flex items-center space-x-2">
                        @php $pp = optional(auth()->user())->pp; @endphp
                        <img
                            src="{{ $pp ? asset('storage/'.$pp) : asset('images/default-avatar.png') }}"
                            alt="Profile Picture"
                            class="w-8 h-8 rounded-full">
                        <span class="hidden md:inline text-sm">{{ Auth::user()->name }}</span>
                    </button>

                    <div class="hidden group-hover:block group-active:block group-focus-within:block absolute right-0 mt-2 w-40 bg-white text-black border rounded shadow-lg z-50">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
                @else
                <a href="{{ route('login') }}" class="font-bold px-4 py-1 text-sm rounded-full border border-yellow-500 text-yellow-500 hover:bg-yellow-600 hover:text-white transition-all duration-200 ">Login</a>
                <a href="{{ route('register') }}" class=" font-bold px-4 py-1 text-sm rounded-full bg-yellow-600 text-white hover:bg-white hover:text-yellow-600 transition-all duration-200">Sign up</a>
                @endauth
            </div>
        </div>

    </header>

    <!-- Main Content -->
    <main class="">
        <!-- Flash message -->
        @if (session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
        @endif

        <!-- Page content -->
        @yield('content')
    </main>

    @if (session('success'))
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3000)"
        class="fixed bottom-5 right-5 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
    @endif

</body>

</html>