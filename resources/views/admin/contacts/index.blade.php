@extends('layouts.app')

@section('title','User Contacts')
@section('content')
<div class="max-w-7xl mx-auto px-6 pt-28 pb-12">

  <div class="flex items-center justify-between mb-6">
    <div>
      <h2 class="text-2xl font-bold text-slate-800">📬 User Contacts</h2>
      <p class="text-sm text-slate-500 mt-1">Kelola pesan masuk dari pengguna — balas atau tandai sebagai selesai.</p>
    </div>

    <div class="flex items-center gap-3">
      <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex items-center gap-2">
        <input name="q" type="search" value="{{ request('q') }}" placeholder="Search name / subject"
               class="px-3 py-2 border border-slate-200 rounded-lg shadow-sm bg-white text-sm focus:ring-2 focus:ring-teal-200 focus:border-teal-400" />
        <button type="submit" class="px-3 py-2 bg-teal-600 text-white rounded-lg text-sm">Search</button>
      </form>

      <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex items-center">
        <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-sm bg-white">
          <option value="">All status</option>
          <option value="open" {{ request('status')=='open' ? 'selected' : '' }}>Open</option>
          <option value="replied" {{ request('status')=='replied' ? 'selected' : '' }}>Replied</option>
        </select>
      </form>
    </div>
  </div>

  <!-- Table on large screens, card list on small -->
  <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <div class="hidden lg:block">
      <table class="w-full table-auto">
        <thead class="bg-slate-50">
          <tr class="text-left text-sm text-slate-600">
            <th class="px-6 py-4">User</th>
            <th class="px-6 py-4">Subject</th>
            <th class="px-6 py-4 text-center">Status</th>
            <th class="px-6 py-4 text-center">Last Update</th>
            <th class="px-6 py-4 text-center">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($contacts as $contact)
          <tr class="hover:bg-slate-50">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-semibold">
                  {{ strtoupper(substr($contact->user->name,0,1)) }}
                </div>
                <div>
                  <div class="text-sm font-medium text-slate-800">{{ $contact->user->name }}</div>
                  <div class="text-xs text-slate-500">{{ $contact->user->email }}</div>
                </div>
              </div>
            </td>

            <td class="px-6 py-4">
              <div class="text-sm text-slate-700 line-clamp-1">{{ $contact->subject ?? '-' }}</div>
              <div class="text-xs text-slate-400 mt-1">{{ Str::limit($contact->message, 60) }}</div>
            </td>

            <td class="px-6 py-4 text-center">
              @if($contact->status === 'replied')
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-medium">Replied</span>
              @else
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-medium">Open</span>
              @endif
            </td>

            <td class="px-6 py-4 text-center text-sm text-slate-500">
              {{ $contact->updated_at->diffForHumans() }}
            </td>

            <td class="px-6 py-4 text-center">
              <a href="{{ route('admin.contacts.show', $contact->id) }}" class="inline-flex items-center gap-2 px-3 py-2 bg-sky-600 text-white rounded-md text-sm hover:shadow">
                View
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="px-6 py-12 text-center text-slate-500">
              Tidak ada pesan masuk.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Mobile / small screens: card list -->
    <div class="lg:hidden divide-y">
      @forelse($contacts as $contact)
      <div class="p-4">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 font-semibold">
              {{ strtoupper(substr($contact->user->name,0,1)) }}
            </div>
            <div>
              <div class="text-sm font-medium text-slate-800">{{ $contact->user->name }}</div>
              <div class="text-xs text-slate-500">{{ $contact->subject ?? '-' }}</div>
              <div class="text-xs text-slate-400 mt-1">{{ $contact->updated_at->diffForHumans() }}</div>
            </div>
          </div>

          <div class="flex flex-col items-end gap-2">
            <div>
              @if($contact->status === 'replied')
                <span class="inline-flex items-center px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-medium">Replied</span>
              @else
                <span class="inline-flex items-center px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-xs font-medium">Open</span>
              @endif
            </div>
            <a href="{{ route('admin.contacts.show', $contact->id) }}" class="px-3 py-1 bg-sky-600 text-white rounded-md text-xs">View</a>
          </div>
        </div>
      </div>
      @empty
      <div class="p-6 text-center text-slate-500">Tidak ada pesan masuk.</div>
      @endforelse
    </div>
  </div>

  <!-- Pagination -->
  <div class="mt-6">
    {{ $contacts->withQueryString()->links() }}
  </div>
</div>
@endsection
