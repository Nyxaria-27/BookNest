@extends('layouts.app')
@section('title','Edit About')

@section('content')
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Edit About</h1>

  @if(session('success'))
    <div class="mb-4 text-green-600">{{ session('success') }}</div>
  @endif

  <form action="{{ route('about.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Title --}}
    <label class="block mb-2 text-sm font-medium">Judul</label>
    <input type="text" name="title" value="{{ old('title', $about->title ?? '') }}"
      class="w-full border rounded p-3 mb-4" placeholder="Judul About Us">

    {{-- Image --}}
    <label class="block mb-2 text-sm font-medium">Gambar</label>
    @if(!empty($about->image))
      <div class="mb-3">
        <img src="{{ asset('storage/' . $about->image) }}" alt="About Image" class="w-48 h-32 object-cover rounded">
      </div>
    @endif
    <input type="file" name="image" class="w-full border rounded p-2 mb-4">

    {{-- Content --}}
    <label class="block mb-2 text-sm font-medium">Konten (HTML atau teks)</label>
    <textarea name="content" rows="10" class="w-full border rounded p-3 mb-4">{{ old('content', $about->content ?? '') }}</textarea>

    <div class="flex gap-3">
      <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded">Simpan</button>
      <a href="{{ route('welcome') }}" class="px-4 py-2 border rounded">Kembali</a>
    </div>
  </form>
</div>
@endsection
