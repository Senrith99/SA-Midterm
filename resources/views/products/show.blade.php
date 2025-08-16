@extends('layouts.base')
@section('title', $product->name)



@section('content')
<div class="grid md:grid-cols-2 gap-8">
  <div>
    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full rounded-lg shadow-sm">
  </div>
  <div>
    <h1 class="text-3xl font-semibold">{{ $product->name }}</h1>
    <div class="mt-2 text-xl text-gray-700">{{ $product->priceMoney() }}</div>
    <p class="mt-4 text-gray-600 leading-relaxed">{{ $product->description }}</p>

    <form method="POST" action="{{ route('cart.add',$product) }}" class="mt-6">
      @csrf
      <button class="rounded bg-gray-900 text-white px-4 py-2 hover:bg-black">
        Add to cart
      </button>
    </form>
  </div>
</div>
@endsection
