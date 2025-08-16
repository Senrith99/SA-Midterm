@extends('layouts.base')


@section('title','Products')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Products</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach($products as $p)
  <div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <a href="{{ route('products.show',$p) }}">
      <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-full h-48 object-cover">
    </a>
    <div class="p-4">
      <a href="{{ route('products.show',$p) }}" class="font-medium hover:underline">
        {{ $p->name }}
      </a>
      <div class="text-gray-600 mt-1">{{ $p->priceMoney() }}</div>

      <form method="POST" action="{{ route('cart.add',$p) }}" class="mt-4">
        @csrf
        <button class="w-full rounded bg-gray-900 text-white px-3 py-2 hover:bg-black">
          Add to cart
        </button>
      </form>
    </div>
  </div>
@endforeach
</div>
@endsection
