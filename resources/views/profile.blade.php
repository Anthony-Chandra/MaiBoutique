@extends('template.navbar')
@section('title')
    Home
@endsection
@section('content')
    <header class="display-6 text-center fw-normal">
        My Profile
    </header>
    <div class="position relative">
        <div class="card position-absolute start-50 top-50 translate-middle" style="width: 30rem;">
            <h1 class="h3 p-2 text-light bg-secondary text-center">{{ $user->role }}</h1>
            <h1 class="h5 text-center fw-bold">Username: {{ $user->username }}</h1>
            <h1 class="h5 text-center">{{ $user->email }}</h1>
            <h1 class="h5 text-center">Address: {{ $user->address }}</h1>
            <h1 class="h5 text-center">Phone: {{ $user->phone }}</h1>
            <div class="card-footer d-flex justify-content-around">
                @member
                    <a class="btn btn-primary" href="/editProfile">Edit Profile</a>
                @endmember
                <a class="btn btn-light border-secondary" href="/editPassword">Edit Password</a>
            </div>
        </div>


    </div>
@endsection
