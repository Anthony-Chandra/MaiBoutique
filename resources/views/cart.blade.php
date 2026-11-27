@extends('template.navbar')
@section('title')
    Cart
@endsection
@section('content')
    @if (session()->has('success'))
        <div class="alert alert-danger">
            {{ session()->get('success') }}
        </div>
    @endif
    @if (session()->has('Error'))
        <div class="alert alert-danger">
            {{ session()->get('Error') }}
        </div>
    @endif
    <header class="display-6 text-center fw-normal">
        Check What You've Bought!
    </header>
    <div class="d-flex justify-content-end mx-2">
        <h1 class="h4 mx-2">Total Price: Rp{{ $carts->totalPrice }}</h1>
        <form action="/cart/checkOut" method="POST">
            @csrf
            <input type="hidden" value="{{ $carts->totalPrice }}" name="totalPrice">
            <button class="btn btn-primary" type="submit">Check Out({{ $carts->totalQty }})</button>
        </form>

    </div>
    <div class="d-flex flex-wrap justify-content-center">
        @foreach ($carts as $cart)
            <div class="card m-4" style="width: 18rem;">
                <img src={{ url('storage/ItemsImage/' . $cart->items->image) }} class="card-img-top" alt="...">
                <div class="card-header">
                    <h4 class="h4">{{ $cart->items->name }}</h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-start">Rp{{ number_format($cart->items->price * $cart->quantity, 0, ',', '.') }}</p>
                    <p class="text-start">Qty: {{ $cart->quantity }}</p>
                    <div class="mt-auto">
                        <a href="detailCart/{{ $cart->items->item_id }}" type="button" class="btn btn-primary">Edit
                            Cart</a>
                        <a href="/cart/deleteCart/{{ $cart->carts_id }}" type="button" class="btn btn-danger">Remove From
                            Cart</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="m-5 d-flex justify-content-center">
        {{ $carts->links() }}
    </div>
@endsection
