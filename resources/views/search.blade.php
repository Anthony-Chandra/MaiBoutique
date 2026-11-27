@extends('template.navbar')
@section('title')
    Search
@endsection
@section('content')
    <header class="display-6 text-center fw-normal my-3">
        Search Your Favorite Clothes!
    </header>
    <div class="">
        <form action="/search/value" method="POST" class="d-flex justify-content-center">
            @csrf
            <div class="col-9 mx-2">
                <input type="text" class="form-control" name="search">
            </div>
            <button type="submit" class="btn btn-primary col-1">Search</button>
        </form>
    </div>
    <div class="d-flex flex-wrap justify-content-center">
        @if ($items != null)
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
        @endif
    </div>
@endsection
