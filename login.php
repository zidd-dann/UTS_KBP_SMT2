<?php
session_start();
include 'koneksi.php';
?>

<!doctype html>
<html>
    <head>
        <meta charset="utf-8" />
        <title>Login</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                margin: 0;
                padding: 20px;
                min-height: 100vh;
                color: #333;
            }

            .container {
                max-width: 420px;
                margin: 60px auto;
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.15);
                overflow: hidden;
                padding: 40px 30px;
            }

            h2 {
                text-align: center;
                color: #2c3e50;
                margin-bottom: 20px;
                font-size: 2em;
                font-weight: 400;
                letter-spacing: 1px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            label {
                display: block;
                margin-bottom: 8px;
                color: #555;
                font-weight: 600;
            }

            input[type="text"], input[type="password"] {
                width: 100%;
                padding: 12px 14px;
                border: 1px solid #d7dde4;
                border-radius: 8px;
                font-size: 1em;
                box-sizing: border-box;
            }

            input[type="text"]:focus, input[type="password"]:focus {
                outline: none;
                border-color: #3498db;
                box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            }

            .login-btn {
                width: 100%;
                background: linear-gradient(135deg, #27ae60, #2ecc71);
                color: white;
                padding: 12px;
                border: 0;
                border-radius: 25px;
                font-size: 1em;
                font-weight: 600;
                cursor: pointer;
                transition: 0.3s ease;
            }

            .login-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(39,174,96,0.35);
            }

            .message {
                background: #ffe8e6;
                color: #c0392b;
                border: 1px solid #e6b0aa;
                border-radius: 8px;
                padding: 10px;
                margin-bottom: 20px;
                text-align: center;
            }

            .text-center {
                text-align: center;
                margin-top: 20px;
                color: #7f8c8d;
                font-size: 0.9rem;
            }

            .text-center a {
                color: #3498db;
                text-decoration: none;
            }

            .text-center a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <?php
        include_once 'functions.php';
        
        $message = '';
        if (isset($_POST['login'])) {
            $user = authenticateUser($koneksi, $_POST['username'], $_POST['password']);
            
            if ($user) {
                $_SESSION['login'] = $user;
                showAlert("Login berhasil!");
                redirect("index.php");
            } else {
                $message = "Username atau password salah!";
            }
        }
        ?>
        <div class="container">
            <h2>Login</h2>

            <?php if (!empty($message)): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" name="login" class="login-btn">LOGIN</button>
                <p class="text-center">Don't have an account? <a href="register.php">Register here</a></p>
            </form>
        </div>
    </body>
</html>
