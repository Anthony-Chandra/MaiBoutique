<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign In</title>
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
                <div class="card-header text-center h4">Sign In</div>
                <div class="card-body">
                    @if (session()->has('Error'))
                        <div class="alert alert-danger">
                            {{ session()->get('Error') }}
                        </div>
                    @endif
                    <form action="/login" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="Email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="Email" name="email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="Password" class="form-label">Password:</label>
                            <input type="password" class="form-control" id="Password" name="password"
                                placeholder="(5-20 letters)" required>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="RememberMe" name="rememberMe">
                            <label class="form-check-label" for="RememberMe">Remember me</label>
                        </div>
                        @if ($errors->any())
                            @foreach ($errors->all() as $error)
                                <div class="text-danger">{{ $error }}</div>
                            @endforeach
                        @endif
                        <button type="submit" class="btn btn-success w-100">Sign In</button>
                        <h1 class="h6 fw-light text-center mt-3">Not Registered yet? <a class="h6 d-inline"
                                href="/signup">Register Here</a></h1>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
