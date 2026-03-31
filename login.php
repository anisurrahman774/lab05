<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // SQL Injection থেকে বাঁচতে Escape করা ভালো
    $email = $conn->real_escape_string($email);

    $sql = "SELECT * FROM sellers WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['seller_id'] = $row['id'];
            $_SESSION['shop_name'] = $row['shop_name'];

            if (isset($_POST['remember'])) {
                setcookie("user_email", $email, time() + (86400 * 7), "/");
            } else {
                setcookie("user_email", "", time() - 3600, "/");
            }
            header("Location: dashboard.php");
        } else {
            $error = "Invalid password. Please try again.";
        }
    } else {
        $error = "User not found! Please check your email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daraz Seller Center | Login</title>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eff0f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); width: 400px; }
        .logo-area { text-align: center; margin-bottom: 30px; }
        .logo-area h2 { color: #f85606; font-size: 28px; margin: 0; font-weight: 700; }
        
        /* Professional Alert Box */
        .alert { background-color: #fff2f2; color: #d32f2f; padding: 12px; border-radius: 4px; border: 1px solid #ffcdd2; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; }
        .alert i { margin-right: 10px; font-size: 16px; }

        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i { position: absolute; left: 12px; top: 14px; color: #9e9e9e; }
        .input-group input { width: 100%; padding: 12px 12px 12px 40px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 15px; transition: 0.3s; }
        .input-group input:focus { border-color: #f85606; outline: none; box-shadow: 0 0 0 2px rgba(248, 86, 6, 0.1); }

        .options { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; font-size: 14px; color: #757575; }
        .remember-me { display: flex; align-items: center; cursor: pointer; }
        .remember-me input { margin-right: 8px; cursor: pointer; accent-color: #f85606; }

        .btn-login { width: 100%; padding: 14px; background: #f85606; color: white; border: none; font-weight: bold; cursor: pointer; border-radius: 4px; font-size: 16px; transition: 0.3s; }
        .btn-login:hover { background: #d34805; box-shadow: 0 4px 12px rgba(248, 86, 6, 0.3); }

        .footer { text-align: center; margin-top: 25px; font-size: 14px; color: #757575; }
        .footer a { color: #f85606; text-decoration: none; font-weight: 600; }
        .footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo-area">
        <h2>Seller Login</h2>
    </div>

    <!-- Professional Alert Box for Errors -->
    <?php if($error): ?>
        <div class="alert">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email Address" value="<?php if(isset($_COOKIE['user_email'])) echo $_COOKIE['user_email']; ?>" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="options">
            <label class="remember-me">
                <input type="checkbox" name="remember" <?php if(isset($_COOKIE['user_email'])) echo "checked"; ?>> Remember Me
            </label>
            <a href="#" style="color:#757575; text-decoration:none;">Forgot Password?</a>
        </div>

        <button type="submit" name="login" class="btn-login">LOGIN</button>
    </form>

    <div class="footer">
        New here? <a href="signup.php">Create an account</a>
    </div>
</div>

</body>
</html>