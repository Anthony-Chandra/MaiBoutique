@extends('template.navbar')
@section('title')
    History
@endsection
@section('content')
    @if (session()->has('success'))
        <div class="alert alert-danger">
            {{ session()->get('success') }}
        </div>
    @endif
    <header class="display-6 text-center fw-normal">
        My History
    </header>
    <div class="d-flex flex-wrap justify-content-start">
        @foreach ($TransactionHeader as $transaction)
            <div class="mx-3 my-2 w-100" style="background-color: rgba(248,249,250,255);">
                <h1 class="h4">
                    {{ date('Y-m-d', strtotime($transaction->created_at)) }}</h1>
                <ul>
                    @foreach ($transaction->TransactionDetails as $transactionDetails)
                        <li class="fw-normal">{{ $transactionDetails->quantity }} pc(s)
                            {{ $transactionDetails->items->name }}
                            <span class="mx-3">Rp{{ number_format($transactionDetails->subtotal, 0, '.', ',') }}</span>
                        </li>
                    @endforeach
                </ul>
                <h1 class="h4">Total Price Rp{{ number_format($transaction->total, 0, '.', ',') }}</h1>
            </div>
        @endforeach
    </div>
@endsection
