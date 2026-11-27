@extends('template.navbar')
@section('title')
    Home
@endsection
@section('content')
    @if (session()->has('success'))
        <div class="alert alert-danger">
            {{ session()->get('success') }}
        </div>
    @endif
    <header class="display-6 text-center fw-normal">
        Find Your Best Clothes here!
    </header>
    <div class="d-flex flex-wrap justify-content-center">
        @foreach ($items as $item)
            <div class="card m-4" style="width: 18rem;">
                <img src={{ url('storage/ItemsImage/' . $item->image) }} class="card-img-top" alt="...">
                <div class="card-header">
                    <h4 class="h4">{{ $item->name }}</h4>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="text-start">Rp{{ number_format($item->price, 0, ',', '.') }}</p>
                    <div class="mt-auto">
                        <a href="clothes/{{ $item->item_id }}" type="button" class="btn btn-primary">More Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="m-5 d-flex justify-content-center">
        {{ $items->links() }}
    </div>
@endsection
