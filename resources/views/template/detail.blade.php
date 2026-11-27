@extends('template.navbar')
@section('title')
    @yield('title')
@endsection
@section('content')
    <header class="display-6 text-center fw-normal mb-3">
        @yield('subtitle')
    </header>
    <div class="card mb-3 mx-auto" style="width: 70%">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ url('storage/ItemsImage/' . $item->image) }}" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title">{{ $item->name }}</h3>
                    <h5 class="border-bottom border-3 pb-2">
                        Rp{{ number_format($item->price, 0, ',', '.') }}</h5>
                    <h5 class="card-title">Product Detail</h5>
                    <p class="card-text border-bottom border-5 pb-2">{{ $item->description }}</p>
                    @member
                        <h6 class="h6">Quantity :</h6>
                        <form action="@yield('FormAction')" method="POST" class="d-flex justify-content-between row mx-2 mb-3">
                            @csrf
                            <div class="col-5">
                                <input type="hidden" value="{{ $item->item_id }}" name="id">
                                <input type="number" class="form-control" name="quantity" value="@yield('quantity')">
                            </div>
                            <button class="btn col-5 btn-success" type="submit">@yield('SuccessButton')</button>
                            @if ($errors->any())
                                @foreach ($errors->all() as $error)
                                    <div class="text-danger">{{ $error }}</div>
                                @endforeach
                            @endif
                        </form>
                    @endmember
                    <div class="row mx-2 justify-content-between">
                        <a class="btn btn-danger col-5" href="@yield('BackLink')" type="button">@yield('DangerButton')</a>
                        @admin
                            <form class="col-5" action="/clothes/deleteClothes" method="POST">
                                @csrf
                                <input type="hidden" value="{{$item->item_id}}" name="id">
                                <button type="submit" class="btn btn-danger w-100">Delete
                                    Item</button>
                            </form>
                        @endadmin
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
