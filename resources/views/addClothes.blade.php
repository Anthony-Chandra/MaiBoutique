@extends('template.navbar')
@section('title')
    Add Item
@endsection
@section('content')
    <div class="card my-3 mx-auto" style="width: 70%">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <form class="p-4" enctype="multipart/form-data" style="background-color: rgba(248,249,250,255);"
            action="/addClothes/add" method="POST">
            @csrf
            <header class="h1 text-center">Add Item</header>
            <div class="mb-3">
                <label for="Image" class="form-label">Clothes Image</label>
                <input type="file" class="form-control" id="Image" name="image">
            </div>
            <div class="mb-3">
                <label for="Name" class="form-label">Clothes Name</label>
                <input type="text" class="form-control" id="Name" name="name">
            </div>
            <div class="mb-3">
                <label for="Desc" class="form-label">Clothes Desc</label>
                <input type="text" class="form-control" id="Desc" name="desc">
            </div>
            <div class="mb-3">
                <label for="Price" class="form-label">Clothes Price</label>
                <input type="number" class="form-control" id="Price" name="price">
            </div>
            <div class="mb-3">
                <label for="Stock" class="form-label">Clothes Stock</label>
                <input type="number" class="form-control" id="Stock" name="stock">
            </div>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="text-danger">{{ $error }}</div>
                @endforeach
            @endif
            <button type="submit" class="btn btn-primary">Add Item</button>
        </form>
    </div>
@endsection
