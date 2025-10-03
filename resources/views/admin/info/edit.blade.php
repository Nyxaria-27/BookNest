@extends('layouts.app')

@section('title', 'Edit Info')

@section('content')
<div class="max-w-4xl mx-auto pt-20 p-6 bg-white rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-6">Edit Info</h1>

    @if (session('success'))
    <div class="bg-green-100 text-green-800 p-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.info.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block font-semibold mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $info->title) }}"
                class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Content</label>
            <textarea name="content" id="editor" rows="6"
                class="w-full border rounded px-3 py-2">{{ old('content', $info->content) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-semibold mb-1">Image (optional)</label>
            @if($info->image)
            <img src="{{ asset('storage/'.$info->image) }}" alt="Info Image" class="h-32 mb-2">
            @endif
            <input type="file" name="image" class="w-full">
        </div>

        <button type="submit"
            class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700 transition">
            Save Changes
        </button>
    </form>
</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => console.error(error));
</script>
@endsection