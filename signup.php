<?php
include 'db.php';

$registration_success = false; // শুরুতে এটি false থাকবে
$error_message = "";

if (isset($_POST['signup'])) {
    $shop_name = $_POST['shop_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // ইমেইল অলরেডি আছে কি না চেক করা (ঐচ্ছিক কিন্তু ভালো প্র্যাকটিস)
    $checkEmail = "SELECT * FROM sellers WHERE email='$email'";
    $res = $conn->query($checkEmail);

    if ($res->num_rows > 0) {
        $error_message = "Email already exists!";
    } else {
        $sql = "INSERT INTO sellers (shop_name, email, phone, password) VALUES ('$shop_name', '$email', '$phone', '$password')";
        if ($conn->query($sql) === TRUE) {
            $registration_success = true; // সফল হলে true হবে
        } else {
            $error_message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daraz Seller Center | Sign Up</title>
    <!-- আইকনের জন্য FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #eff0f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 4px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 380px; text-align: center; }
        h2 { color: #f85606; margin-bottom: 25px; font-weight: 500; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 2px; box-sizing: border-box; outline: none; font-size: 14px; }
        input:focus { border-color: #f85606; }
        .btn-orange { width: 100%; padding: 12px; background: #f85606; color: white; border: none; font-weight: bold; cursor: pointer; border-radius: 2px; font-size: 16px; text-transform: uppercase; }
        .btn-orange:hover { background: #d34805; }
        
        /* Success Screen Styles */
        .success-box i { font-size: 60px; color: #4caf50; margin-bottom: 15px; }
        .success-box h3 { color: #333; margin-bottom: 10px; }
        .success-box p { color: #666; margin-bottom: 25px; }
        .btn-login { display: block; text-decoration: none; background: #f85606; color: white; padding: 12px; font-weight: bold; border-radius: 2px; }

        .error-msg { color: #d32f2f; background: #ffebee; padding: 10px; border-radius: 2px; margin-bottom: 10px; font-size: 14px; }
        .footer-link { margin-top: 20px; font-size: 14px; color: #757575; }
        .footer-link a { color: #f85606; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="card">
        <?php if ($registration_success): ?>
            <!-- সফল হলে এই অংশটি দেখাবে -->
            <div class="success-box">
                <i class="fas fa-check-circle"></i>
                <h3>Registration Successful!</h3>
                <p>Welcome to Daraz Seller Community. You can now access your shop dashboard.</p>
                <a href="login.php" class="btn-login">LOGIN NOW</a>
            </div>
        <?php else: ?>
            <!-- সফল না হওয়া পর্যন্ত ফর্মটি দেখাবে -->
            <h2>Become a Seller</h2>
            
            <?php if($error_message) echo "<div class='error-msg'>$error_message</div>"; ?>

            <form method="POST">
                <input type="text" name="shop_name" placeholder="Shop Name" required>
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="signup" class="btn-orange">SIGN UP</button>
            </form>
            
            <div class="footer-link">
                Already have an account? <a href="login.php">Login</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>