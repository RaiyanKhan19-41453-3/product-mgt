@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">{{ isset($category) ? 'Edit Category' : 'Create Category' }}</h1>

<form action="{{ isset($category) ? route('categories.update', $category) : route('categories.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @if(isset($category))
        @method('PUT')
    @endif

    <input type="text" name="name" value="{{ $category->name ?? '' }}" placeholder="Category Name"
           class="border p-2 rounded w-full mb-4">

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
        {{ isset($category) ? 'Update' : 'Create' }}
    </button>
</form>
@endsection
