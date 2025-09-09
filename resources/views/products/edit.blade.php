@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <input type="text" 
               name="name" 
               value="{{ old('name', $product->name) }}" 
               placeholder="Product Name" 
               class="w-full border p-2 rounded">

        <input type="number" 
               step="0.01" 
               name="price" 
               value="{{ old('price', $product->price) }}" 
               placeholder="Price" 
               class="w-full border p-2 rounded">

        <input type="number" 
               name="quantity" 
               value="{{ old('quantity', $product->quantity) }}" 
               placeholder="Quantity" 
               class="w-full border p-2 rounded">

        <textarea name="description" 
                  placeholder="Description" 
                  class="w-full border p-2 rounded">{{ old('description', $product->description) }}</textarea>

        <div>
            <label class="block mb-2">Categories</label>
            <select name="categories[]" multiple class="w-full border p-2 rounded">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" 
                        {{ in_array($cat->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
