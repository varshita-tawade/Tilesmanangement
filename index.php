<?php include('db_connect.php'); 
// Database madhun real-time stats aanne (Optional but recommended)
$total_stock_res = mysqli_query($conn, "SELECT SUM(stock_qty_sqft) as total FROM tiles_master");
$total_stock = mysqli_fetch_assoc($total_stock_res)['total'] ?? 0;

$total_sales_res = mysqli_query($conn, "SELECT SUM(amount_paid) as total FROM payments");
$total_sales = mysqli_fetch_assoc($total_sales_res)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Tiles Management | Admin Dashboard</title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                        url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover; background-position: center; background-attachment: fixed;
            color: #fff; height: 100vh;
        }

        .overlay {
            width: 100%; height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background: rgba(0, 0, 0, 0.4);
        }

        .header { text-align: center; margin-bottom: 40px; }
        .header h1 {
            font-size: 3rem; letter-spacing: 5px; margin: 0;
            text-transform: uppercase; border-bottom: 2px solid #fff;
            display: inline-block; padding-bottom: 10px;
        }
        .header p { font-size: 1.2rem; font-weight: 300; margin-top: 10px; }

        /* Stats Cards Section */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 20px; width: 90%; max-width: 1200px; margin-bottom: 50px;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2); padding: 20px;
            text-align: center; border-radius: 5px; transition: 0.3s;
        }
        .stat-card:hover { background: rgba(255, 255, 255, 0.2); }
        .stat-card h3 { margin: 0; font-size: 0.9rem; text-transform: uppercase; color: #ccc; }
        .stat-card p { font-size: 1.8rem; margin: 10px 0 0; font-weight: bold; }

        /* Navigation Buttons */
        .button-grid {
            display: grid; grid-template-columns: repeat(3, 1fr);
            gap: 20px; width: 90%; max-width: 900px;
        }
        .nav-btn {
            background: #fff; color: #000; border: none; padding: 20px;
            font-size: 1.1rem; font-weight: bold; text-transform: uppercase;
            cursor: pointer; transition: 0.4s; text-align: center;
            text-decoration: none; border-radius: 2px;
        }
        .nav-btn:hover { background: #000; color: #fff; border: 1px solid #fff; }
        
        /* Highlighting New Sale Button */
        .sale-btn { background: #ffd700; color: #000; } 

        .logout-btn {
            margin-top: 40px; color: #ff4d4d; text-decoration: none;
            font-weight: bold; border: 1px solid #ff4d4d; padding: 10px 25px;
            border-radius: 30px; transition: 0.3s;
        }
        .logout-btn:hover { background: #ff4d4d; color: #fff; }
    </style>
</head>
<body>

<div class="overlay">
    <div class="header">
        <h1>MARBLE & TILES</h1>
        <p>Premium Inventory Management System</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Available Stock</h3>
            <p><?php echo number_format($total_stock); ?> sq.ft</p>
        </div>
        <div class="stat-card">
            <h3>Total Sales</h3>
            <p>₹ <?php echo number_format($total_sales); ?></p>
        </div>
        <div class="stat-card">
            <h3>Payments Pending</h3>
            <p>₹ 85,000</p>
        </div>
        <div class="stat-card">
            <h3>Low Stock Alerts</h3>
            <p style="color: #ffcc00;">03 Items</p>
        </div>
    </div>

    <div class="button-grid">
        <a href="inventory.php" class="nav-btn">📦 Manage Stock</a>
        <a href="sales.php" class="nav-btn sale-btn">📑 Create New Sale</a>
        <a href="view_payments.php" class="nav-btn">💳 Payment History</a>
        <a href="view_customers.php" class="nav-btn">👥 Customer Records</a>
        <a href="reports.php" class="nav-btn">📈 Sales Reports</a>
        <a href="settings.php" class="nav-btn">⚙️ Settings</a>
    </div>

    <a href="login.php" class="logout-btn">ADMIN LOGOUT</a>
</div>

</body>
</html>