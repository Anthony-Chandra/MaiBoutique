<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <style>
        body {
            background-color: rgba(238, 238, 238, 255);
        }
    </style>
</head>

<body>
    <div class="container-fluid vh-100">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="card-md text-dark mb-3" style="background-color: rgba(253,222,223,255); width: 24rem;">
                <div class="card-header text-center h4">Sign Up</div>
                <div class="card-body">
                    @if (session()->has('success'))
                        <div class="alert alert-success">
                            {{ session()->get('success') }}
                        </div>
                    @endif
                    <form action="/register" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="username" class="form-label">Username:</label>
                            <input type="text" class="form-control" id="username" name="Username"
                                placeholder="(5-20 letters)" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" name="Email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" class="form-control" id="password" name="Password"
                                placeholder="(5-20 letters)" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="Phone" class="form-label">Phone Number:</label>
                            <input type="text" class="form-control" id="Phone" name="PhoneNumber"
                                placeholder="(10-13 letters)" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="address" class="form-label">Address:</label>
                            <input type="text" class="form-control" id="address" name="Address"
                                placeholder="min 5 letters" required>
                        </div>
                        @if ($errors->any())
                            @foreach ($errors->all() as $error)
                                <div class="text-danger">{{ $error }}</div>
                            @endforeach
                        @endif
                        <button type="submit" class="btn btn-success w-100">Submit</button>
                        <h1 class="h6 fw-light text-center mt-3">Already Registered? <a class="h6 d-inline"
                                href="/signin">Sign In Here</a></h1>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
