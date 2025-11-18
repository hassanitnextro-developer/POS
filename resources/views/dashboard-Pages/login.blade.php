<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{asset('assets/plugins/fontawesome/css/all.min.css')}}">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Dark Gradient Background */
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            padding: 50px 40px;
            width: 450px;
            animation: fadeIn 1s ease-in-out;
        }
        .logo-box {
            background: #2c5364; /* Dark background behind logo */
            padding: 15px;
            border-radius: 12px;
            display: inline-block;
        }
        .logo-box img {
            max-width: 120px;
            filter: brightness(0) invert(1); /* White logo ko dark me visible karega */
        }
        .login-title {
            font-weight: 700;
            font-size: 28px;
            margin: 20px 0 10px;
            color: #222;
        }
        .login-subtitle {
            font-size: 15px;
            color: #6c757d;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 15px;
        }
        .form-control:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 6px rgba(106,17,203,0.4);
        }
        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            border: none;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #2575fc, #6a11cb);
            transform: translateY(-2px);
        }
        .form-check-label {
            font-size: 14px;
        }
        .extra-links {
            font-size: 14px;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <!-- Logo Box -->
        <div class="logo-box mb-3">
            <img src="https://www.itnextro.com/uploads/websetting/1753098791_logo.png" alt="Logo">
        </div>

        <!-- Title -->
        <h3 class="login-title">Sign in From Your Account</h3>
        <p class="login-subtitle">Sign in to access your admin panel</p>

        <!-- Error -->
        @if (session('fail'))
            <div class="alert alert-danger text-start">
                {{ session('fail') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{route('login.attempt')}}" method="post">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email Address" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <!-- Remember + Forgot -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
            </div>

            <!-- Submit -->
            <div class="d-grid">
                <button type="submit" class="btn btn-login text-white">Sign In</button>
            </div>
        </form>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
