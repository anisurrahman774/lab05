<?php
session_start();

// Authentication Check: সেশন না থাকলে লগইন পেজে পাঠাবে
if (!isset($_SESSION['seller_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz Seller Center | Dashboard</title>
    <!-- FontAwesome Icons এর জন্য CDN লিঙ্ক -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #eff0f5; display: flex; min-height: 100vh; }

        /* Sidebar Design */
        .sidebar { width: 250px; background-color: #212121; color: white; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; text-align: center; background-color: #f85606; font-size: 20px; font-weight: bold; }
        .sidebar-menu { flex: 1; padding: 20px 0; }
        .menu-item { padding: 15px 25px; cursor: pointer; display: flex; align-items: center; color: #b0b0b0; text-decoration: none; transition: 0.3s; }
        .menu-item i { margin-right: 15px; width: 20px; }
        .menu-item:hover, .menu-item.active { background-color: #333; color: #f85606; }
        .logout-btn { background-color: #d32f2f; color: white; padding: 15px; text-align: center; text-decoration: none; font-weight: bold; }

        /* Main Content Design */
        .main-content { flex: 1; padding: 30px; }
        .top-nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 15px 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .welcome-text h2 { color: #333; font-size: 24px; }
        .welcome-text span { color: #f85606; }

        /* Stat Cards */
        .stats-container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; align-items: center; }
        .stat-icon { width: 50px; height: 50px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 20px; margin-right: 15px; }
        .icon-blue { background: #e3f2fd; color: #1976d2; }
        .icon-green { background: #e8f5e9; color: #388e3c; }
        .icon-orange { background: #fff3e0; color: #f57c00; }
        .icon-purple { background: #f3e5f5; color: #7b1fa2; }
        .stat-info h3 { font-size: 22px; color: #333; }
        .stat-info p { font-size: 14px; color: #757575; }

        /* Recent Orders Table */
        .recent-orders { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .recent-orders h3 { margin-bottom: 20px; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px; background-color: #f5f5f5; color: #555; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #333; }
        .status { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fff9c4; color: #fbc02d; }
        .status-shipped { background: #c8e6c9; color: #388e3c; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">Daraz Seller</div>
        <div class="sidebar-menu">
            <a href="#" class="menu-item active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="#" class="menu-item"><i class="fas fa-box"></i> Products</a>
            <a href="#" class="menu-item"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="#" class="menu-item"><i class="fas fa-bullhorn"></i> Promotions</a>
            <a href="#" class="menu-item"><i class="fas fa-wallet"></i> Finance</a>
            <a href="#" class="menu-item"><i class="fas fa-cog"></i> Account Settings</a>
        </div>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Nav -->
        <div class="top-nav">
            <div class="welcome-text">
                <h2>Welcome back, <span><?php echo $_SESSION['shop_name']; ?></span>!</h2>
            </div>
            <div class="profile-info">
                <i class="fas fa-user-circle" style="font-size: 30px; color: #f85606;"></i>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon icon-blue"><i class="fas fa-shopping-bag"></i></div>
                <div class="stat-info"><h3>120</h3><p>Total Sales</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-green"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info"><h3>৳ 45,000</h3><p>Total Revenue</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-orange"><i class="fas fa-clock"></i></div>
                <div class="stat-info"><h3>05</h3><p>Pending Orders</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon icon-purple"><i class="fas fa-star"></i></div>
                <div class="stat-info"><h3>4.8</h3><p>Store Rating</p></div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div class="recent-orders">
            <h3>Recent Orders</h3>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Product Name</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#DZ-1092</td>
                        <td>Samsung Galaxy S23 Ultra</td>
                        <td>25 Mar 2026</td>
                        <td>৳ 1,15,000</td>
                        <td><span class="status status-shipped">Shipped</span></td>
                    </tr>
                    <tr>
                        <td>#DZ-1093</td>
                        <td>Sony WH-1000XM5 Headphone</td>
                        <td>28 Mar 2026</td>
                        <td>৳ 35,000</td>
                        <td><span class="status status-pending">Pending</span></td>
                    </tr>
                    <tr>
                        <td>#DZ-1094</td>
                        <td>Apple Watch Series 8</td>
                        <td>29 Mar 2026</td>
                        <td>৳ 42,000</td>
                        <td><span class="status status-pending">Pending</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>