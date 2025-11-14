<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Page Title --}}
    <title>@yield('title', 'ICE-SHOP')</title>

    {{-- Favicon / Tab Logo --}}
    <link rel="icon" href="{{ asset('images/logo1.jpg') }}" type="image/png">

    {{-- CSS --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }
        .card {
            border: 1px solid #000;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            width: 100%;
            max-width: 500px;
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #ddd;
            text-align: center;
            padding: 20px;
        }
        .card-header h4 {
            margin: 0;
            font-weight: bold;
            color: #4A90E2;
        }
        .card-body {
            padding: 30px;
        }
        .form-label {
            font-weight: 500;
            color: #333;
        }
        .form-control {
            border: 1px solid #c8ccd2;
            border-radius: 6px;
            height: 46px;
            font-size: 15px;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #4A90E2;
            box-shadow: 0 0 0 0.1rem rgba(74,144,226,.25);
        }
        .btn-primary {
            background-color: #4A90E2;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            padding: 12px;
            font-size: 16px;
        }
        .btn-primary:hover {
            background-color: #357ABD;
        }
        .text-center a {
            color: #4A90E2;
            text-decoration: none;
            font-weight: 500;
            display: block;
            margin-top: 10px;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875em;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="col-md-6">
        <div class="card shadow-sm border border-dark">
            <div class="card-header">
                <h4><strong>Create a New Account</strong></h4>
            </div>
            <div class="card-body bg-white">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <!-- Button -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Register</button>
                        <a href="{{ route('login') }}" class="text-center">Already have an account? Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
