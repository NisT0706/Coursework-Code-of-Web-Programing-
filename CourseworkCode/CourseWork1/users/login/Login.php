<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../../includes/DatabaseConnection.php';
include '../../includes/DataBaseFunctions.php';

$error = '';
$login_value = '';

// Xử lý form submit
if (isset($_POST['login']) && isset($_POST['password'])) {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $login_value = $login; // Giữ lại giá trị để hiển thị lại
    
    try {
        if (empty($login) || empty($password)) {
            $error = 'Please fill in all fields.';
        } else {
            $result = authenticateUser($pdo, $login, $password);
            
            if (isset($result['success']) && isset($result['user'])) {
                $user = $result['user'];
                if ($user['is_active']) {
                    // Đăng nhập thành công
                    $_SESSION["Authorised"] = "Y";
                    $_SESSION["user_id"] = $user['id'];
                    $_SESSION["username"] = $user['username'];
                    $_SESSION["email"] = $user['email'];
                    $_SESSION["full_name"] = $user['full_name'];
                    
                    header('Location: ../index.php');
                    exit();
                } else {
                    $error = 'Your account is inactive. Please contact admin.';
                }
            } elseif (isset($result['error'])) {
                $error = $result['error'];
            }
        }
    } catch (Exception $e) {
        $error = 'System error. Please try again later.';
    }
}

// Xử lý error từ URL parameters (nếu có)
if (isset($_GET['error']) && empty($error)) {
    switch($_GET['error']) {
        case 'invalid':
            $error = 'Invalid email/username or password.';
            break;
        case 'inactive':
            $error = 'Your account is inactive. Please contact admin.';
            break;
        case 'session':
            $error = 'Session expired. Please login again.';
            break;
        case 'missing':
            $error = 'Please fill in all fields.';
            break;
        default:
            $error = 'Login error. Please try again.';
    }
    
    if (isset($_GET['login'])) {
        $login_value = htmlspecialchars($_GET['login'], ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <style>
        .login-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 3px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #007cba;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #005a8b;
        }
        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
            padding: 10px;
            background-color: #fff0f0;
            border: 1px solid #ffcdd2;
            border-radius: 3px;
        }
        .back-link {
            text-align: center;
            margin-top: 15px;
        }
        .back-link a {
            color: #007cba;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 style="text-align: center;">User Login</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="login">Email or Username:</label>
                <input type="text" name="login" id="login" 
                       value="<?= htmlspecialchars($login_value, ENT_QUOTES, 'UTF-8') ?>" 
                       required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="back-link">
            <a href="../../index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>