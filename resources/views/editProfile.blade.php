@extends('template.navbar')
@section('title')
    Edit Profile
@endsection
@section('content')
    <div class="card my-3 mx-auto" style="width: 70%">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        <form class="p-4" enctype="multipart/form-data" style="background-color: rgba(248,249,250,255);"
            action="/editProfile/update" method="POST">
            @csrf
            <header class="h1 text-center">Edit Profile</header>
            <div class="mb-3">
                <label for="Username" class="form-label">Username</label>
                <input type="text" class="form-control" id="Username" name="username" value="{{ $user->username }}">
            </div>
            <div class="mb-3">
                <label for="Email" class="form-label">Email</label>
                <input type="email" class="form-control" id="Email" name="email" value="{{ $user->email }}">
            </div>
            <div class="mb-3">
                <label for="Phone" class="form-label">Phone Number</label>
                <input type="text" class="form-control" id="Phone" name="phone" value="{{$user->phone}}">
            </div>
            <div class="mb-3">
                <label for="Address" class="form-label">Address</label>
                <input type="text" class="form-control" id="Address" name="address" value="{{$user->address}}">
            </div>
            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    <div class="text-danger">{{ $error }}</div>
                @endforeach
            @endif
            <a href="/profile" class="btn btn-light btn-outline-secondary">Back</a>
            <button class="btn btn-success" type="submit">Save Update</button>
        </form>
    </div>
@endsection
