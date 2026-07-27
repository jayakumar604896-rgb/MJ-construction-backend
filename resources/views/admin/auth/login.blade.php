<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MJ Construction CRM</title>
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #F06529;
            --primary-hover: #D44A13;
            --primary-glow: rgba(240, 101, 41, 0.35);
            --dark-bg: #0C2B5C;
            --dark-accent: #061B3B;
            --white: #FFFFFF;
            --text-main: #1F2937;
            --text-muted: #6B7280;
            --font-heading: 'Outfit', sans-serif;
            --font-body: 'Inter', sans-serif;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: var(--font-body);
            background-color: var(--dark-accent);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Construction Blueprint Background Grid */
        .bg-grid {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: 
                radial-gradient(rgba(240, 101, 41, 0.15) 1px, transparent 1px),
                linear-gradient(to right, rgba(12, 43, 92, 0.8), rgba(6, 27, 59, 0.95));
            background-size: 30px 30px, 100% 100%;
            z-index: 1;
        }

        /* Glowing Orbs for Creative Aesthetic */
        .orb-1 {
            position: absolute;
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(240, 101, 41, 0.25) 0%, rgba(0,0,0,0) 70%);
            top: -50px; left: -50px;
            border-radius: 50%;
            z-index: 2;
            animation: pulse 8s ease-in-out infinite alternate;
        }

        .orb-2 {
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(12, 43, 92, 0.8) 0%, rgba(0,0,0,0) 70%);
            bottom: -100px; right: -100px;
            border-radius: 50%;
            z-index: 2;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 0.7; }
            100% { transform: scale(1.15); opacity: 1; }
        }

        /* Glassmorphism Container */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 460px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-radius: 16px;
            padding: 44px 40px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card-top-bar {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--dark-bg) 0%, var(--primary) 100%);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .brand-logo-badge {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, var(--primary) 0%, #D44A13 100%);
            color: var(--white);
            border-radius: 16px;
            display: inline-flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 1.8rem;
            font-family: var(--font-heading);
            margin-bottom: 14px;
            box-shadow: 0 8px 20px var(--primary-glow);
            position: relative;
        }

        .brand-logo-badge::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 20px;
            border: 2px dashed rgba(240, 101, 41, 0.4);
        }

        .brand-header h1 {
            font-family: var(--font-heading);
            color: var(--dark-bg);
            font-size: 1.7rem;
            letter-spacing: -0.5px;
        }

        .brand-header h1 span { color: var(--primary); }

        .brand-header p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 6px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-label-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .form-group label {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--dark-bg);
        }

        .forgot-link {
            font-size: 0.82rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
            cursor: pointer;
        }

        .forgot-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 16px;
            color: #9CA3AF;
            font-size: 1rem;
            transition: color 0.2s;
        }

        .form-control {
            width: 100%;
            padding: 14px 44px 14px 44px;
            border: 1.5px solid #E5E7EB;
            border-radius: 10px;
            font-family: var(--font-body);
            font-size: 0.95rem;
            color: var(--text-main);
            background-color: #FAFAFA;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            background-color: var(--white);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-glow);
        }

        .form-control:focus + .input-icon, .input-wrapper:focus-within .input-icon {
            color: var(--primary);
        }

        /* Password Eye Toggle Icon */
        .toggle-password {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #9CA3AF;
            cursor: pointer;
            padding: 6px;
            font-size: 1rem;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--dark-bg);
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary) 0%, #D44A13 100%);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: var(--font-heading);
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            box-shadow: 0 8px 20px var(--primary-glow);
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px var(--primary-glow);
        }

        .alert-box {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background-color: #FDE8E8;
            color: #9B1C1C;
            border: 1px solid #FBD5D5;
        }

        .alert-success {
            background-color: #DEF7EC;
            color: #03543F;
            border: 1px solid #BCF0DA;
        }

        /* Forgot Password Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(12, 43, 92, 0.75);
            backdrop-filter: blur(6px);
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active { display: flex; }

        .modal-card {
            background: var(--white);
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            padding: 32px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .modal-title-row h3 {
            color: var(--dark-bg);
            font-size: 1.3rem;
        }

        .modal-close-btn {
            background: none;
            border: none;
            font-size: 1.4rem;
            color: var(--text-muted);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="bg-grid"></div>
    <div class="orb-1"></div>
    <div class="orb-2"></div>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="card-top-bar"></div>

            <div class="brand-header">
                <div class="brand-logo-badge">MJ</div>
                <h1>MJ <span>CONSTRUCTION</span></h1>
                <p>Sign in to access your Admin CRM Panel</p>
            </div>

            @if(session('success'))
                <div class="alert-box alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-box alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-control" placeholder="admin@mjconstruction.com" required value="{{ old('email') }}">
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-label-row">
                        <label for="password">Password</label>
                        <span class="forgot-link" onclick="openForgotModal()">Forgot Password?</span>
                    </div>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility()" aria-label="Toggle Password Visibility">
                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In to Dashboard
                </button>
            </form>
        </div>
    </div>

    <!-- Forgot Password Modal -->
    <div class="modal-overlay" id="forgotModal">
        <div class="modal-card">
            <div class="modal-title-row">
                <h3>Reset Password</h3>
                <button type="button" class="modal-close-btn" onclick="closeForgotModal()">&times;</button>
            </div>
            <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 20px;">
                Enter your admin email address below to receive password reset instructions.
            </p>

            <form action="{{ route('admin.forgot') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Admin Email Address</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control" placeholder="admin@mjconstruction.com" required>
                    </div>
                </div>
                <button type="submit" class="btn-submit" style="margin-top: 15px;">
                    <i class="fa-solid fa-paper-plane"></i> Send Recovery Link
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        function openForgotModal() {
            document.getElementById('forgotModal').classList.add('active');
        }

        function closeForgotModal() {
            document.getElementById('forgotModal').classList.remove('active');
        }
    </script>
</body>
</html>
