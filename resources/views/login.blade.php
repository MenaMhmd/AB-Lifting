<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In - Safety Control Service</title>

    <style>
        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }



        body {

            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;

            background: #1a2b4a;

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 20px;

            position: relative;

            overflow: hidden;

        }



        .bg-animation {

            position: fixed;

            inset: 0;

            z-index: 0;

            background: #1a2b4a;

        }



        .bg-animation::before {

            content: '';

            position: absolute;

            inset: -30%;

            background:

                radial-gradient(circle at 20% 30%, rgba(52, 211, 153, 0.2), transparent 50%),

                radial-gradient(circle at 80% 60%, rgba(33, 150, 243, 0.15), transparent 55%),

                radial-gradient(circle at 50% 90%, rgba(52, 211, 153, 0.15), transparent 50%);

            filter: blur(80px);

            animation: aurora 18s ease-in-out infinite alternate;

        }



        @keyframes aurora {

            50% {

                transform: translate(40px, -60px) scale(1.2);

            }

        }



        .auth-container {

            background: rgba(255, 255, 255, 0.98);

            border-radius: 24px;

            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.2);

            overflow: hidden;

            width: 100%;

            max-width: 1000px;

            display: flex;

            min-height: 600px;

            animation: slideIn 0.5s ease-out;

            position: relative;

            z-index: 1;

            border: 1px solid rgba(255, 255, 255, 0.1);

        }



        @keyframes slideIn {

            from {

                opacity: 0;

                transform: translateY(-30px);

            }



            to {

                opacity: 1;

                transform: translateY(0);

            }

        }



        .auth-left {

            flex: 1;

            background: linear-gradient(135deg, #1a2b4a 0%, #0f1a2f 100%);

            padding: 60px 50px;

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

            color: white;

            position: relative;

            overflow: hidden;

        }



        .auth-left::before {

            content: '';

            position: absolute;

            width: 200%;

            height: 200%;

            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 1px, transparent 1px);

            background-size: 30px 30px;

            animation: moveBackground 20s linear infinite;

        }



        @keyframes moveBackground {

            0% {

                transform: translate(0, 0);

            }



            100% {

                transform: translate(30px, 30px);

            }

        }



        .auth-left-content {

            position: relative;

            z-index: 1;

            text-align: center;

        }



        .logo {

            font-size: 28px;

            font-weight: bold;

            margin-bottom: 20px;

            text-transform: uppercase;

            letter-spacing: 2px;

        }



        .auth-left h2 {

            font-size: 36px;

            margin-bottom: 20px;

            line-height: 1.3;

            font-weight: 700;

            background: linear-gradient(135deg, #fff 0%, #a5b4fc 100%);

            -webkit-background-clip: text;

            -webkit-text-fill-color: transparent;

            background-clip: text;

        }



        .auth-left p {

            font-size: 16px;

            opacity: 0.9;

            line-height: 1.6;

        }



        .crane-icon {

            font-size: 80px;

            margin-bottom: 20px;

            opacity: 0.8;

        }



        .auth-right {

            flex: 1;

            padding: 60px 50px;

            display: flex;

            flex-direction: column;

            justify-content: center;

        }



        .auth-header {

            text-align: center;

            margin-bottom: 40px;

        }



        .auth-header h1 {

            font-size: 32px;

            color: #2c2c2c;

            margin-bottom: 10px;

        }



        .auth-header p {

            color: #666;

            font-size: 14px;

        }



        .form-group {

            margin-bottom: 25px;

            position: relative;

        }



        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #333;

            font-weight: 500;

            font-size: 14px;

        }



        .input-wrapper {

            position: relative;

        }



        .input-icon {

            position: absolute;

            left: 15px;

            top: 50%;

            transform: translateY(-50%);

            color: #999;

            font-size: 18px;

        }



        .form-control {

            width: 100%;

            padding: 14px 15px 14px 45px;

            border: 2px solid #e0e0e0;

            border-radius: 10px;

            font-size: 15px;

            transition: all 0.3s ease;

            background: #f8f9fa;

        }



        .form-control:focus {

            outline: none;

            border-color: #667eea;

            background: white;

            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);

        }



        .password-toggle {

            position: absolute;

            right: 15px;

            top: 50%;

            transform: translateY(-50%);

            cursor: pointer;

            color: #999;

            font-size: 18px;

            user-select: none;

        }



        .checkbox-group {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 25px;

        }



        .checkbox-wrapper {

            display: flex;

            align-items: center;

        }



        .checkbox-wrapper input[type="checkbox"] {

            width: 18px;

            height: 18px;

            margin-right: 8px;

            cursor: pointer;

            accent-color: #667eea;

        }



        .checkbox-wrapper label {

            margin: 0;

            font-size: 14px;

            color: #666;

            cursor: pointer;

        }



        .forgot-link {

            color: #667eea;

            text-decoration: none;

            font-size: 14px;

            font-weight: 500;

            transition: color 0.3s ease;

        }



        .forgot-link:hover {

            color: #764ba2;

        }



        .btn-primary {

            width: 100%;

            padding: 16px;

            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

            color: white;

            border: none;

            border-radius: 12px;

            font-size: 16px;

            font-weight: 600;

            cursor: pointer;

            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

            margin: 20px 0;

            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);

            position: relative;

            overflow: hidden;

            z-index: 1;

        }



        .btn-primary::before {

            content: '';

            position: absolute;

            top: 0;

            left: 0;

            width: 100%;

            height: 100%;

            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);

            opacity: 0;

            transition: opacity 0.3s ease;

            z-index: -1;

        }



        .btn-primary:hover::before {

            opacity: 1;

        }



        .btn-primary:hover {

            transform: translateY(-2px);

            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);

        }



        .divider {

            display: flex;

            align-items: center;

            text-align: center;

            margin: 25px 0;

            color: #999;

            font-size: 14px;

        }



        .divider::before,

        .divider::after {

            content: '';

            flex: 1;

            border-bottom: 1px solid #e0e0e0;

        }



        .divider span {

            padding: 0 15px;

        }



        .social-login {

            display: flex;

            gap: 15px;

            margin-bottom: 25px;

        }



        .social-btn {

            flex: 1;

            padding: 12px;

            border: 2px solid #e0e0e0;

            border-radius: 10px;

            background: white;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

            font-size: 14px;

            font-weight: 500;

            transition: all 0.3s ease;

        }



        .social-btn:hover {

            border-color: #667eea;

            background: #fff5f3;

        }



        .auth-footer {

            text-align: center;

            margin-top: 30px;

            font-size: 14px;

            color: #6b7280;

        }



        .auth-footer a.signup-link {

            color: #667eea;

            text-decoration: none;

            font-weight: 600;

            transition: all 0.3s ease;

            display: inline-flex;

            align-items: center;

            position: relative;

            padding: 5px 0;

        }



        .auth-footer a.signup-link::after {

            content: '→';

            margin-left: 5px;

            transition: transform 0.3s ease;

        }



        .auth-footer a.signup-link:hover::after {

            transform: translateX(5px);

        }



        .auth-footer a:hover {

            color: #764ba2;

            text-decoration: underline;

        }



        @media (max-width: 768px) {

            .auth-container {

                flex-direction: column;

            }



            .auth-left {

                padding: 40px 30px;

                min-height: 250px;

            }



            .auth-right {

                padding: 40px 30px;

            }



            .crane-icon {

                font-size: 60px;

            }

        }
    </style>

</head>



<body>

    <div class="auth-container">

        <div class="auth-left">

            <div class="auth-left-content">
                <div class="crane-icon">       
                <img src="{{asset("assets/img/abllogo.png")}}" width="120px" height="90px" style="border-radius:20px; background: transparent;" alt="" data-aos="fade-in">
                </div>
                <div class="logo">AB Lifting</div>
                <h2>Welcome Back!</h2>
                <p>Leading provider of marine and petroleum safety solutions in Egypt</p>
            </div>

        </div>



        <div class="auth-right">

            <div class="auth-header">

                <h1>Sign In</h1>

                <p>Enter your credentials to access your account</p>

            </div>

            @if($errors->any())
            <div style="background: #fee; border: 1px solid #fcc; padding: 10px; border-radius: 5px; margin-bottom: 20px;">

                <ul style="margin: 0; padding-left: 20px; color: #c00;">

                    @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

            @endif



            @if(session('success'))

            <div style="background: #efe; border: 1px solid #cfc; padding: 10px; border-radius: 5px; margin-bottom: 20px; color: #060;">

                {{ session('success') }}

            </div>

            @endif

            <form action="{{ route('login') }}" method="POST">

                @csrf

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <div class="input-wrapper">

                        <span class="input-icon">📧</span>

                        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>

                    </div>

                </div>



                <div class="form-group">

                    <label for="password">Password</label>

                    <div class="input-wrapper">

                        <span class="input-icon">🔒</span>

                        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>

                        <span class="password-toggle" onclick="togglePassword()">👁️</span>

                    </div>

                </div>



                <div class="checkbox-group">

                    <div class="checkbox-wrapper">

                        <input type="checkbox" id="remember" name="remember">

                        <label for="remember">Remember me</label>

                    </div>

                    <a href="{{ route('home') }}" class="forgot-link">Forgot Password?</a>

                </div>



                <button type="submit" class="btn-primary">Sign In</button>



                <div class="auth-footer">

                    Don't have an account? <a href="{{ route('register') }}" class="signup-link">Sign Up</a>

                </div>

            </form>

        </div>

    </div>



    <!-- SweetAlert2 JS -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <script>
        @if($errors-> any())
        let errorMessages = '';
        @foreach($errors->all() as $error)
        errorMessages += '{{ $error }}<br>';
        @endforeach

        Swal.fire({
            icon: 'error',
            title: 'Login Failed',
            html: errorMessages,
            confirmButtonColor: '#667eea',
            confirmButtonText: 'Try Again'
        });
        @endif

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('
            success ') }}',
            confirmButtonColor: '#667eea',
            timer: 2000,
            showConfirmButton: false
        });
        @endif

        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>



</html>