@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Add Product</h1>

    <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="text" name="name" placeholder="Product Name" class="w-full border p-2 rounded">

        <input type="number" step="0.01" name="price" placeholder="Price" class="w-full border p-2 rounded">

        <input type="number" name="quantity" placeholder="Quantity" class="w-full border p-2 rounded">

        <textarea name="description" placeholder="Description" class="w-full border p-2 rounded"></textarea>

        <div>
            <label class="block mb-2">Categories</label>
            <select name="categories[]" multiple class="w-full border p-2 rounded">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection
