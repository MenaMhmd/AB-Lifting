<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Safety Control Service</title>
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
            min-height: 650px;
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
            flex: 1.2;
            padding: 0;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .auth-form-container {
            padding: 60px 50px;
            max-height: 100vh;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(102, 126, 234, 0.5) transparent;
            -ms-overflow-style: none;
            scroll-behavior: smooth;
        }

        .auth-form-container::-webkit-scrollbar {
            width: 6px;
        }

        .auth-form-container::-webkit-scrollbar-track {
            background: transparent;
        }

        .auth-form-container::-webkit-scrollbar-thumb {
            background-color: rgba(102, 126, 234, 0.5);
            border-radius: 3px;
        }

        .auth-form-container::-webkit-scrollbar-thumb:hover {
            background-color: rgba(102, 126, 234, 0.7);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 35px;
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
            margin-bottom: 20px;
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

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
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

        .auth-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #6b7280;
        }

        .auth-footer a.signin-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            position: relative;
            padding: 5px 0;
        }

        .auth-footer a.signin-link::after {
            content: '→';
            margin-left: 5px;
            transition: transform 0.3s ease;
        }

        .auth-footer a.signin-link:hover::after {
            transform: translateX(5px);
        }

        .auth-footer a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }

        .strength-meter {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 5px;
        }

        .strength-meter-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
        }

        .strength-weak {
            background: #ff5722;
            width: 33%;
        }

        .strength-medium {
            background: #ff9800;
            width: 66%;
        }

        .strength-strong {
            background: #4caf50;
            width: 100%;
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
                min-height: 100vh;
                border-radius: 0;
            }

            .auth-left {
                padding: 40px 30px;
                min-height: 200px;
            }

            .auth-right {
                padding: 0;
                flex: 1;
            }

            .auth-form-container {
                padding: 30px 25px;
                max-height: 70vh;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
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
                <div class="logo">AB <span style="color: var(--accent-color);">Lifting</span> </div>
                <h2>Join Us Today!</h2>
                <p>Start managing your safety operations with the leading provider in Egypt</p>
            </div>
        </div>

        <div class="auth-right">
            <div class="auth-form-container">
                <div class="auth-header">
                    <h1>Create Account</h1>
                    <p>Fill in the details to get started</p>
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
                <form action="{{ route('register') }}" method="POST" onsubmit="return validateForm()">
                    @csrf
                    <!-- Add CSRF token for Laravel -->
                    <!-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> -->

                    <div class="form-row">
                        <div class="form-group">
                            <label for="first-name">First Name</label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input type="text" id="first-name" name="first_name" class="form-control" placeholder="John" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="last-name">Last Name</label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input type="text" id="last-name" name="last_name" class="form-control" placeholder="Doe" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📧</span>
                            <input type="email" id="email" name="email" class="form-control" placeholder="john.doe@example.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📱</span>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+20 123 456 7890" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Create a strong password" required oninput="checkPasswordStrength()">
                            <span class="password-toggle" onclick="togglePassword('password')">👁️</span>
                        </div>
                        <div class="strength-meter">
                            <div class="strength-meter-fill" id="strength-meter"></div>
                        </div>
                        <div class="password-strength" id="password-strength"></div>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirm Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔒</span>
                            <input type="password" id="confirm-password" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                            <span class="password-toggle" onclick="togglePassword('confirm-password')">👁️</span>
                        </div>
                    </div>

                    <div class="checkbox-wrapper">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">I agree to the <a href="#" class="forgot-link">Terms & Conditions</a> and <a href="#" class="forgot-link">Privacy Policy</a></label>
                    </div>

                    <button type="submit" class="btn-primary">Create Account</button>

                    <div class="auth-footer">
                        Already have an account? <a href="/login" class="signin-link">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Show error messages
        @if($errors->any())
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

        // Show success message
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