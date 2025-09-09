@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Products</h1>
        <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Product</a>
    </div>

    <table class="w-full border-collapse border border-gray-300">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">Name</th>
                <th class="border p-2">Price</th>
                <th class="border p-2">Quantity</th>
                <th class="border p-2">Categories</th>
                <th class="border p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td class="border p-2">{{ $product->name }}</td>
                <td class="border p-2">{{ $product->price }}</td>
                <td class="border p-2">{{ $product->quantity }}</td>
                <td class="border p-2">
                    @foreach($product->categories as $cat)
                        <span class="bg-gray-200 text-sm px-2 py-1 rounded">{{ $cat->name }}</span>
                    @endforeach
                </td>
                <td class="border p-2">
                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600">Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 ml-2">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
