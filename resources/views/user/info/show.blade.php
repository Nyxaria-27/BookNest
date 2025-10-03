@extends('layouts.app')

@section('title', $info->title)

@section('content')
<div class="max-w-4xl mx-auto pt-20 p-6">
    <h1 class="text-3xl font-bold mb-4">{{ $info->title }}</h1>

    @if($info->image)
    <img src="{{ asset('storage/' . $info->image) }}" alt="Info Image">
     @endif

    <div class="prose max-w-none">
        {!! $info->content !!}
    </div>
</div>
@endsection