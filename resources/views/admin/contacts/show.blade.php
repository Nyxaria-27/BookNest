@extends('layouts.app')

@section('title','Contact Detail')
@section('content')
<div class="max-w-4xl mx-auto px-6 pt-28 pb-12">

  <div class="flex items-center justify-between mb-6">
    <div>
      <h2 class="text-2xl font-bold text-slate-800">📩 Contact from {{ $contact->user->name }}</h2>
      <p class="text-sm text-slate-500 mt-1">Lihat pesan lengkap dan kirim balasan langsung dari sini.</p>
    </div>

    <div class="flex items-center gap-3">
      <a href="{{ route('admin.contacts.index') }}" class="px-3 py-2 bg-slate-100 text-slate-700 rounded-md text-sm">Back</a>
      @if($contact->status !== 'replied')
        <form action="{{ route('admin.contacts.markReplied', $contact->id) }}" method="POST">
          @csrf
          <button type="submit" class="px-3 py-2 bg-emerald-100 text-emerald-700 rounded-md text-sm">Mark Replied</button>
        </form>
      @endif
    </div>
  </div>

  <div class="grid lg:grid-cols-3 gap-6">
    <!-- Left: meta + user -->
    <div class="lg:col-span-1 bg-white rounded-2xl shadow p-5">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-semibold text-lg">
          {{ strtoupper(substr($contact->user->name,0,1)) }}
        </div>
        <div>
          <div class="text-sm font-semibold text-slate-800">{{ $contact->user->name }}</div>
          <div class="text-xs text-slate-500">{{ $contact->user->email }}</div>
        </div>
      </div>

      <div class="mt-5 text-sm text-slate-600">
        <div><strong>Subject:</strong> {{ $contact->subject ?? '-' }}</div>
        <div class="mt-3"><strong>Status:</strong>
          @if($contact->status === 'replied')
            <span class="inline-flex items-center px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs">Replied</span>
          @else
            <span class="inline-flex items-center px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs">Open</span>
          @endif
        </div>
        <div class="mt-3 text-xs text-slate-400"><strong>Last update:</strong> {{ $contact->updated_at->format('d M Y H:i') }}</div>
      </div>
    </div>

    <!-- Middle: message -->
    <div class="lg:col-span-2 space-y-6">
      <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-3">User Message</h3>
        <div class="prose text-slate-700">
          <p class="whitespace-pre-line">{{ $contact->message }}</p>
        </div>
      </div>

      @if($contact->admin_reply)
      <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-3">Admin Reply</h3>
        <div class="prose text-slate-700">
          <p class="whitespace-pre-line">{{ $contact->admin_reply }}</p>
        </div>
      </div>
      @endif

      <!-- Reply form -->
      <div class="bg-white rounded-2xl shadow p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-3">Send Reply</h3>

        @if(session('success'))
          <div class="mb-4 text-sm text-emerald-700">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.contacts.reply', $contact->id) }}" method="POST" class="space-y-4">
          @csrf

          <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Reply Message</label>
            <textarea name="admin_reply" rows="6" required
                      class="w-full border border-slate-200 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-200 focus:border-teal-400"></textarea>
            <x-input-error :messages="$errors->get('admin_reply')" class="mt-2" />
          </div>

          <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-md shadow">Send Reply</button>

            @if($contact->status !== 'replied')
              <button formaction="{{ route('admin.contacts.reply_and_mark', $contact->id) }}" formmethod="POST" class="px-4 py-2 bg-emerald-500 text-white rounded-md shadow">
                Send & Mark Replied
              </button>
            @endif

            <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 border rounded-md text-sm">Cancel</a>
          </div>
        </form>
      </div>

    </div>
  </div>

</div>
@endsection
