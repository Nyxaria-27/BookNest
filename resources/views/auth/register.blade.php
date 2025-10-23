<x-guest-layout>
  <main class="min-h-screen flex items-center justify-center bg-gradient-to-b from-slate-50 to-white py-12">
    <div class="w-full max-w-5xl mx-auto px-6">

      <!-- Container: left = illustration, right = form (mirror dari login) -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center bg-white border border-slate-100 rounded-2xl shadow-lg overflow-hidden">

        <!-- LEFT: Illustration + short benefits -->
        <aside class="p-10 bg-slate-50">
          <div class="mb-6 text-center">
            <div class="w-36 h-24 mx-auto mb-4">
              <!-- simple book stack SVG -->
              <svg viewBox="0 0 64 44" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                <rect x="2" y="4" width="28" height="36" rx="2" fill="#F0F9FF"/>
                <rect x="34" y="4" width="28" height="36" rx="2" fill="#ECFEF5"/>
                <path d="M6 8h20" stroke="#BFDBFE" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M38 8h20" stroke="#BBF7D0" stroke-width="1.5" stroke-linecap="round"/>
              </svg>
            </div>

            <h2 class="text-xl text-slate-800 font-bold">Join BookNest</h2>
            <p class="text-sm text-slate-500 mt-2">Create an account to save favorites, manage orders, and get curated picks.</p>
          </div>

          <ul class="space-y-4 mt-6">
            <li class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-md bg-white border border-slate-100 flex items-center justify-center text-sky-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zM12 8v8"></path></svg>
              </div>
              <div>
                <div class="text-sm font-medium text-slate-800">Personalized Picks</div>
                <div class="text-xs text-slate-500">Get recommendations based on your tastes.</div>
              </div>
            </li>

            <li class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-md bg-white border border-slate-100 flex items-center justify-center text-emerald-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v4H3V3zm0 8h18v10H3V11z"/></svg>
              </div>
              <div>
                <div class="text-sm font-medium text-slate-800">Easy Orders</div>
                <div class="text-xs text-slate-500">Track purchases and deliveries from your account.</div>
              </div>
            </li>

            <li class="flex items-start gap-3">
              <div class="w-9 h-9 rounded-md bg-white border border-slate-100 flex items-center justify-center text-amber-500">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12v6m0 0l-3-3m3 3l3-3M12 6v6"></path></svg>
              </div>
              <div>
                <div class="text-sm font-medium text-slate-800">Local Pickup</div>
                <div class="text-xs text-slate-500">Pickup option where available.</div>
              </div>
            </li>
          </ul>

          <div class="mt-8 text-center">
            <blockquote class="text-sm italic text-slate-600">“A good book is an event in my life.” —<span class="font-semibold text-slate-800">Stendhal</span></blockquote>
          </div>
        </aside>

        <!-- RIGHT: Register form -->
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

          <h1 class="text-2xl font-bold text-slate-800 mb-2">Create your account</h1>
          <p class="text-sm text-slate-500 mb-6">Sign up to save favorites and get the best reading suggestions.</p>

          <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
              <label for="name" class="text-sm font-medium text-slate-700 block mb-2">Full name</label>
              <x-text-input id="name" name="name" type="text" :value="old('name')" required autofocus
                class="w-full rounded-lg border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-sky-200 focus:border-sky-400 transition" placeholder="Your full name" />
              <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="text-sm font-medium text-slate-700 block mb-2">Email address</label>
              <x-text-input id="email" name="email" type="email" :value="old('email')" required
                class="w-full rounded-lg border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-sky-200 focus:border-sky-400 transition" placeholder="name@example.com" />
              <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
              <label for="password" class="text-sm font-medium text-slate-700 block mb-2">Password</label>
              <x-text-input id="password" name="password" type="password" required
                class="w-full rounded-lg border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-sky-200 focus:border-sky-400 transition" placeholder="Create a strong password" />
              <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm -->
            <div>
              <label for="password_confirmation" class="text-sm font-medium text-slate-700 block mb-2">Confirm password</label>
              <x-text-input id="password_confirmation" name="password_confirmation" type="password" required
                class="w-full rounded-lg border border-slate-200 px-4 py-3 bg-white focus:ring-2 focus:ring-sky-200 focus:border-sky-400 transition" placeholder="Repeat your password" />
              <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Terms -->
            <!-- <div class="flex items-start gap-3">
              <input type="checkbox" name="terms" required class="w-4 h-4 mt-1 text-sky-600 border border-slate-300 rounded">
              <label class="text-sm text-slate-600 leading-relaxed">
                I agree to the
                <a href="#" class="text-sky-600 hover:underline font-medium">Terms of Service</a>
                and
                <a href="#" class="text-sky-600 hover:underline font-medium">Privacy Policy</a>
              </label>
            </div> -->

            <!-- Submit -->
            <div>
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 rounded-lg shadow-sm transition">
                Create Account
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/></svg>
              </button>
            </div>

            <!-- Divider & Login link -->
            <div class="flex items-center gap-3">
              <div class="flex-1 h-px bg-slate-100"></div>
              <div class="text-xs text-slate-400">or</div>
              <div class="flex-1 h-px bg-slate-100"></div>
            </div>

            <div class="text-center">
              <p class="text-sm text-slate-600">
                Already have an account?
                <a href="{{ route('login') }}" class="text-sky-600 font-medium hover:underline">Sign in</a>
              </p>
            </div>
          </form>
        </div>

      </div>
    </div>
  </main>
</x-guest-layout>
