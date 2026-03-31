<?php
session_start();

// সেশন চেক: লগইন না থাকলে লগইন পেজে পাঠাবে
if (!isset($_SESSION['seller'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Center - Daraz</title>
    <!-- FontAwesome আইকনের জন্য CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
        body { background-color: #f4f6f8; display: flex; }

        /* Sidebar Design */
        .sidebar { width: 240px; height: 100vh; background-color: #2c3e50; color: white; position: fixed; left: 0; top: 0; }
        .sidebar-header { padding: 20px; text-align: center; background: #1a252f; border-bottom: 1px solid #34495e; }
        .sidebar-header h2 { color: #f85606; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .menu { padding: 20px 0; }
        .menu-item { padding: 12px 25px; display: flex; align-items: center; gap: 15px; color: #bdc3c7; text-decoration: none; transition: 0.3s; }
        .menu-item:hover, .menu-item.active { background: #34495e; color: #fff; border-left: 4px solid #f85606; }
        .menu-item i { font-size: 18px; width: 25px; }

        /* Main Content Design */
        .main-content { margin-left: 240px; width: calc(100% - 240px); }
        
        /* Top Navbar */
        .navbar { background: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .profile-info { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .profile-img { width: 35px; height: 35px; background: #f85606; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; }
        .logout-btn { background: #fff; border: 1px solid #ddd; padding: 6px 15px; border-radius: 4px; text-decoration: none; color: #555; font-size: 14px; transition: 0.3s; }
        .logout-btn:hover { background: #f85606; color: white; border-color: #f85606; }

        /* Dashboard Body Content */
        .container { padding: 30px; }
        .welcome-section { margin-bottom: 30px; }
        .welcome-section h1 { font-size: 24px; color: #333; }
        .welcome-section p { color: #777; margin-top: 5px; }

        /* Stats Cards Section */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .stat-card { background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-bottom: 4px solid transparent; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.05); }
        .stat-card.orange { border-color: #f85606; }
        .stat-card.blue { border-color: #3498db; }
        .stat-card.green { border-color: #2ecc71; }
        .stat-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .stat-header i { font-size: 24px; color: #ddd; }
        .stat-value { font-size: 28px; font-weight: bold; color: #333; }
        .stat-label { font-size: 14px; color: #777; margin-top: 5px; }

        /* Recent Activity Table (Dummy UI) */
        .recent-activity { margin-top: 40px; background: #fff; padding: 25px; border-radius: 8px; }
        .recent-activity h3 { margin-bottom: 20px; color: #333; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #f8f9fa; padding: 12px; color: #555; border-bottom: 2px solid #eee; }
        td { padding: 15px 12px; border-bottom: 1px solid #eee; color: #666; }
        .status-badge { padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fff3e0; color: #f85606; }
        .status-success { background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>

    <!-- Sidebar Menu -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Daraz</h2>
        </div>
        <nav class="menu">
            <a href="#" class="menu-item active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="#" class="menu-item"><i class="fas fa-box"></i> Products</a>
            <a href="#" class="menu-item"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="#" class="menu-item"><i class="fas fa-bullhorn"></i> Promotions</a>
            <a href="#" class="menu-item"><i class="fas fa-wallet"></i> Finance</a>
            <a href="#" class="menu-item"><i class="fas fa-cog"></i> Settings</a>
        </nav>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="navbar">
            <div class="nav-left">
                <strong>Seller Center Bangladesh</strong>
            </div>
            <div class="nav-right">
                <div class="profile-info">
                    <div class="profile-img">
                        <?php echo strtoupper(substr($_SESSION['seller_name'], 0, 1)); ?>
                    </div>
                    <span><?php echo $_SESSION['seller_name']; ?></span>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Body Content -->
        <div class="container">
            <div class="welcome-section">
                <h1>Welcome back, <?php echo $_SESSION['seller_name']; ?>!</h1>
                <p>Here is what's happening with your shop today.</p>
            </div>

            <!-- Stats Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card orange">
                    <div class="stat-header">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Pending Orders</div>
                </div>

                <div class="stat-card blue">
                    <div class="stat-header">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="stat-value">158</div>
                    <div class="stat-label">Ready to Ship</div>
                </div>

                <div class="stat-card green">
                    <div class="stat-header">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-value">৳ 45,280</div>
                    <div class="stat-label">Total Revenue (Last 30 Days)</div>
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div class="recent-activity">
                <h3>Recent Orders</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer Email</th>
                            <th>Price</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#2958410</td>
                            <td>12 Oct 2023</td>
                            <td>customer1@example.com</td>
                            <td>৳ 1,200</td>
                            <td><span class="status-badge status-pending">Pending</span></td>
                        </tr>
                        <tr>
                            <td>#2958405</td>
                            <td>11 Oct 2023</td>
                            <td>customer2@mail.com</td>
                            <td>৳ 3,500</td>
                            <td><span class="status-badge status-success">Delivered</span></td>
                        </tr>
                        <tr>
                            <td>#2958390</td>
                            <td>10 Oct 2023</td>
                            <td><?php echo $_SESSION['seller']; ?></td> <!-- Test row using your email -->
                            <td>৳ 850</td>
                            <td><span class="status-badge status-success">Shipped</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>