@extends('template.navbar')
@section('title')
    Edit Password
@endsection
@section('content')
    <div class="card my-3 mx-auto" style="width: 70%">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session()->get('success') }}
            </div>
        @endif
        @if (session()->has('Error'))
            <div class="alert alert-danger">
                {{ session()->get('Error') }}
            </div>
        @endif
        <form class="p-4" enctype="multipart/form-data" style="background-color: rgba(248,249,250,255);"
            action="/editPassword/update" method="POST">
            @csrf
            <header class="h1 text-center">Edit Password</header>
            <div class="mb-3">
                <label for="OldPassword" class="form-label">Old Password</label>
                <input type="password" class="form-control" id="OldPassword" name="oldPassword">
            </div>
            <div class="mb-3">
                <label for="NewPassword" class="form-label">New Password</label>
                <input type="password" class="form-control" id="NewPassword" name="newPassword">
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
