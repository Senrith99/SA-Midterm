@extends('layouts.base')
@section('title','Your Cart')


@section('content')
<h1 class="text-2xl font-semibold mb-6">Your Cart</h1>

@if($items->isEmpty())
  <p>Your cart is empty.</p>
@else
  <div class="space-y-4">
    @foreach($items as $line)
      @php($p = $line['product'])
      <div class="bg-white rounded-lg shadow-sm p-4 flex items-center gap-4">
        <img src="{{ $p->image_url }}" alt="{{ $p->name }}" class="w-20 h-16 object-cover rounded">
        <div class="flex-1">
          <div class="font-medium">{{ $p->name }}</div>
          <div class="text-gray-600">{{ $p->priceMoney() }}</div>
        </div>

        <form method="POST" action="{{ route('cart.update',$p) }}" class="flex items-center gap-2">
          @csrf
          <input name="qty" type="number" min="0" value="{{ $line['qty'] }}"
                 class="w-20 rounded border px-2 py-1">
          <button class="rounded bg-gray-900 text-white px-3 py-2 hover:bg-black">Update</button>
        </form>

        <form method="POST" action="{{ route('cart.remove',$p) }}">
          @csrf
          <button class="rounded border px-3 py-2 hover:bg-gray-100">Remove</button>
        </form>
      </div>
    @endforeach
  </div>

  <div class="mt-6 flex items-center justify-between">
    <form method="POST" action="{{ route('cart.clear') }}">
      @csrf
      <button class="rounded border px-3 py-2 hover:bg-gray-100">Clear Cart</button>
    </form>
    <div class="text-xl font-semibold">
      Total: {{ sprintf('$%0.2f', $total/100) }}
    </div>
  </div>
@endif
@endsection
