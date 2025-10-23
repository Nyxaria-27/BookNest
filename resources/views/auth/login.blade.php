<x-guest-layout>
  <main class="min-h-screen flex items-center justify-center bg-gradient-to-b from-slate-50 to-white py-12">
    <div class="w-full max-w-5xl mx-auto px-6">

      <!-- Card container: left = form, right = illustration -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center bg-white border border-slate-100 rounded-2xl shadow-lg overflow-hidden">

        <!-- LEFT: Clean login form -->
        <div class="p-10">
          <div class="mb-6">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
              <div class="w-10 h-10 bg-sky-600 rounded-lg flex items-center justify-center text-white font-bold">BN</div>
              <div>
                <div class="text-slate-800 text-lg font-extrabold">BookNest</div>
                <div class="text-xs text-slate-400 -mt-1">Simple. Fast. Friendly.</div>
              </div>
            </a>
          </div>

          <h1 class="text-2xl font-bold text-slate-800 mb-2">Welcome back</h1>
          <p class="text-sm text-slate-500 mb-6">Sign in to manage your account and continue exploring great books.</p>

          <!-- Session Status -->
          <x-auth-session-status class="mb-4" :status="session('status')" />

          <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
              <label for="email" class="text-sm font-medium text-slate-700 block mb-2">Email</label>
              <x-text-input id="email" name="email" type="email" :value="old('email')" required autofocus
                class="w-full rounded-lg border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-sky-200 focus:border-sky-400 transition" placeholder="name@example.com" />
              <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
              <label for="password" class="text-sm font-medium text-slate-700 block mb-2">Password</label>
              <x-text-input id="password" name="password" type="password" required
                class="w-full rounded-lg border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-sky-200 focus:border-sky-400 transition" placeholder="••••••••" />
              <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between text-sm">
              <label class="flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="w-4 h-4 text-sky-600 border-slate-300 rounded">
                Remember me
              </label>

              @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sky-600 hover:underline">Forgot password?</a>
              @endif
            </div>

            <!-- Submit -->
            <div>
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 rounded-lg shadow-sm transition">
                Sign In
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
              </button>
            </div>

            <!-- Divider -->
            <div class="flex items-center gap-3">
              <div class="flex-1 h-px bg-slate-100"></div>
              <div class="text-xs text-slate-400">or</div>
              <div class="flex-1 h-px bg-slate-100"></div>
            </div>

            <!-- Signup -->
            <div class="text-center">
              <p class="text-sm text-slate-600">
                New here?
                <a href="{{ route('register') }}" class="text-sky-600 font-medium hover:underline">Create an account</a>
              </p>
            </div>

          </form>
        </div>

        <!-- RIGHT: Illustration + benefits (different from original) -->
        <aside class="p-10 bg-slate-50">
          <div class="mb-6">
            <!-- Simple SVG book illustration (no external images) -->
            <div class="w-40 h-28 mx-auto mb-4">
              <svg viewBox="0 0 64 44" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                <rect x="2" y="4" width="28" height="36" rx="2" fill="#EFF6FF"/>
                <rect x="34" y="4" width="28" height="36" rx="2" fill="#E6FFFA"/>
                <path d="M6 8h20" stroke="#BFDBFE" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M6 14h20" stroke="#BFDBFE" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M38 8h20" stroke="#CFFAFE" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M38 14h20" stroke="#CFFAFE" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
            </div>

            <h2 class="text-xl text-slate-800 font-bold text-center">Find your next favorite book</h2>
            <p class="text-sm text-slate-500 text-center mt-2">Curated picks, quick search, and secure checkout — all in one place.</p>
          </div>

          <ul class="space-y-4 mt-6">
            <li class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-md bg-white border border-slate-100 flex items-center justify-center text-sky-600">
                <!-- icon -->
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zM12 8v8"></path></svg>
              </div>
              <div>
                <div class="text-sm font-medium text-slate-800">Quick Search</div>
                <div class="text-xs text-slate-500">Find books instantly by title, author, or ISBN.</div>
              </div>
            </li>

            <li class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-md bg-white border border-slate-100 flex items-center justify-center text-emerald-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v4H3V3zm0 8h18v10H3V11z"/></svg>
              </div>
              <div>
                <div class="text-sm font-medium text-slate-800">Easy Cart</div>
                <div class="text-xs text-slate-500">Save items, review orders, and checkout securely.</div>
              </div>
            </li>

            <li class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-md bg-white border border-slate-100 flex items-center justify-center text-orange-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12v6m0 0l-3-3m3 3l3-3M12 6v6"></path></svg>
              </div>
              <div>
                <div class="text-sm font-medium text-slate-800">Local Pickup</div>
                <div class="text-xs text-slate-500">Pickup option available depending on store settings.</div>
              </div>
            </li>
          </ul>

          <div class="mt-8 text-center">
            <blockquote class="text-sm italic text-slate-600">“A reader lives a thousand lives before he dies.” —<span class="font-semibold text-slate-800">J. M. Barrie</span></blockquote>
          </div>
        </aside>

      </div>
    </div>
  </main>
</x-guest-layout>
