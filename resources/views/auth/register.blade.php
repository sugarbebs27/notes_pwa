<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #ffd6e8, #e6d6ff, #d6fff2);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
            padding: 24px;
            border-radius: 22px;
            background: #ffffff;
            border: 2px solid #d8c8f5;
            box-shadow: 0 15px 30px rgba(150,120,200,0.35);
        }

        .auth-title {
            text-align: center;
            font-weight: 700;
            color: #5a4b7a;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #6b5c7a;
            margin-bottom: 6px;
        }

        .form-control {
            background: #ffffff;
            border: 1px solid #d8c8f5;
            color: #333;
            border-radius: 12px;
            padding: 10px 12px;
        }

        .form-control:focus {
            border-color: #b79ced;
            box-shadow: 0 0 0 0.2rem rgba(183, 156, 237, 0.25);
        }

        .form-control::placeholder {
            color: #9c8fb3;
        }

        .btn-primary {
            background-color: #b79ced;
            border: none;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px;
        }

        .btn-primary:hover {
            background-color: #a688e5;
        }

        .auth-link {
            text-align: center;
            margin-top: 16px;
        }

        .auth-link a {
            color: #8a6fb3;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        .text-danger {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <form action="{{ route('register.store') }}" method="POST" class="auth-card">
        @csrf

        <h4 class="auth-title">Create Account</h4>

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Admin Key (optional)</label>
            <input type="text" name="admin_key" class="form-control" placeholder="Enter admin key if applicable">
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Register
        </button>

        <div class="auth-link">
            <a href="{{ route('login') }}">
                Already have an account? Login
            </a>
        </div>
    </form>

</body>
</html>