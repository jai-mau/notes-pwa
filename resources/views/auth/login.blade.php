<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: system-ui, sans-serif;
            margin: 0;
            padding: 0;
        }
        .auth-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .auth-card {
            width: 90%;
            max-width: 400px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
            box-sizing: border-box;
        }
        .auth-card h5 {
            font-size: 1.2rem;
            margin-bottom: 15px;
        }
        .auth-card input.form-control {
            padding: 10px;
            font-size: 1rem;
        }
        .auth-card input.form-control:disabled {
            background-color: #e9ecef;
            opacity: 0.8;
        }
        .auth-card .btn-primary:disabled {
            background-color: #6c757d;
            border-color: #6c757d;
            opacity: 0.65;
        }
        .auth-card small a {
            color: #0d6efd;
            text-decoration: none;
        }
        .auth-card small a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <form class="auth-card" action="{{ route('login') }}" method="POST">
            @csrf
            <h5 class="text-center mb-3">Login</h5>
            
            <div class="mb-2">
                <input 
                    type="email" 
                    name="email" 
                    class="form-control" 
                    placeholder="Email Address" 
                    value="{{ old('email') }}"
                >
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            
            <div class="mb-3">
                <input 
                    type="password" 
                    name="password" 
                    class="form-control" 
                    placeholder="Password"
                >
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            
            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>
            
            <div class="text-center mt-3">
                <small>Don't have an account? <a href="{{ route('register') }}">Register here</a></small>
            </div>
        </form>
    </div>
</body>
</html>