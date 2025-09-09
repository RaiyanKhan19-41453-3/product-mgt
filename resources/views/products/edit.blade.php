@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" name="name" placeholder="Product Name"
               value="{{ old('name', $product->name) }}"
               class="w-full border p-2 rounded">

        <input type="number" step="0.01" name="price" placeholder="Price"
               value="{{ old('price', $product->price) }}"
               class="w-full border p-2 rounded">

        <input type="number" name="quantity" placeholder="Quantity"
               value="{{ old('quantity', $product->quantity) }}"
               class="w-full border p-2 rounded">

        <textarea name="description" placeholder="Description"
                  class="w-full border p-2 rounded">{{ old('description', $product->description) }}</textarea>

        <!-- Categories as checkboxes -->
        <div>
            <label class="block mb-2 font-semibold">Categories</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($categories as $cat)
                    <label class="flex items-center space-x-2">
                        <input type="checkbox"
                               name="categories[]"
                               value="{{ $cat->id }}"
                               {{ in_array($cat->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>{{ $cat->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>
@endsection
