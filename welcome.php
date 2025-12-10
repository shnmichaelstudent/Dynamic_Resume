<?php
// welcome.php - Public welcome page for non-logged-in users

session_start();

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - User System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            width: 100%;
        }

        .welcome-card {
            background: white;
            padding: 50px 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .logo {
            font-size: 48px;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
            font-size: 36px;
            margin-bottom: 15px;
        }

        .subtitle {
            color: #666;
            font-size: 18px;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 40px 0;
            text-align: left;
        }

        .feature {
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }

        .feature h3 {
            color: #667eea;
            margin-bottom: 10px;
        }

        .feature p {
            color: #666;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 32px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        }

        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 20px;
            border-radius: 5px;
            margin: 30px 0;
            text-align: left;
            color: #1565c0;
        }

        @media (max-width: 600px) {
            .features {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 28px;
            }

            .welcome-card {
                padding: 30px 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-card">
            <div class="logo">👤</div>
            <h1>Welcome to Our User System</h1>
            <p class="subtitle">
                A secure and simple authentication system for managing user accounts. 
                Register today and get instant access to your personal dashboard.
            </p>

            <div class="features">
                <div class="feature">
                    <h3>🔐 Secure</h3>
                    <p>Your password is encrypted with industry-standard bcrypt hashing.</p>
                </div>
                <div class="feature">
                    <h3>⚡ Fast</h3>
                    <p>Instant registration and login with session-based authentication.</p>
                </div>
                <div class="feature">
                    <h3>📊 Dashboard</h3>
                    <p>Access your personalized dashboard after login.</p>
                </div>
                <div class="feature">
                    <h3>📱 Responsive</h3>
                    <p>Works seamlessly on desktop, tablet, and mobile devices.</p>
                </div>
            </div>

            <div class="info-box">
                <strong>ℹ️ Getting Started:</strong> Don't have an account? Click the "Register" button below to create one. 
                Already have an account? Click "Login" to access your dashboard.
            </div>

            <div class="button-group">
                <a href="register.php" class="btn btn-primary">📝 Register Now</a>
                <a href="login.php" class="btn btn-secondary">🔑 Login</a>
            </div>
        </div>
    </div>
</body>
</html>
