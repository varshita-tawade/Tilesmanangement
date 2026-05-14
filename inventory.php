<?php 
include('db_connect.php'); // Database connection file
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>Manage Stock | Luxury Tiles</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #121212; color: #fff; }
        .container { padding: 40px; }
        .header-section { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        h1 { letter-spacing: 3px; text-transform: uppercase; margin: 0; }
        .add-tile-form { background: #1e1e1e; padding: 25px; border-radius: 5px; margin-bottom: 40px; display: flex; gap: 15px; flex-wrap: wrap; border: 1px solid #333; }
        input { background: #000; border: 1px solid #444; color: #fff; padding: 12px; border-radius: 3px; outline: none; flex: 1; min-width: 150px; }
        .btn-add { background: #fff; color: #000; border: none; padding: 12px 25px; font-weight: bold; cursor: pointer; text-transform: uppercase; }
        .btn-add:hover { background: #ccc; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1a; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #333; }
        th { background: #000; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; }
        tr:hover { background: #252525; }
        .back-btn { color: #fff; text-decoration: none; font-size: 0.9rem; border: 1px solid #555; padding: 8px 15px; border-radius: 20px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h1>Inventory Management</h1>
        <a href="index.html" class="back-btn">← Back to Dashboard</a>
    </div>

    <h3>+ Add New Tile Stock</h3>
    <form class="add-tile-form" action="save_tile.php" method="POST">
        <input type="text" name="tile_name" placeholder="Tile Name" required>
        <input type="text" name="size" placeholder="Size (e.g. 2x4)" required>
        <input type="number" name="price" placeholder="Price per Sqft" required>
        <input type="number" name="stock" placeholder="Stock Quantity" required>
        <button type="submit" name="add_tile" class="btn-add">Add to Stock</button>
    </form>

    <h3>Available Tiles List</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tile Name</th>
                <th>Size</th>
                <th>Price (₹)</th>
                <th>Stock (Sqft)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Database madhun data aanne
            $query = "SELECT * FROM tiles_master ORDER BY Id DESC";
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $stock = $row['stock_qty_sqft'];
                    $status_color = ($stock > 20) ? "#00ff00" : "#ff9800";
                    $status_text = ($stock > 20) ? "In Stock" : "Low Stock";

                    echo "<tr>
                            <td>{$row['Id']}</td>
                            <td>{$row['tile_name']}</td>
                            <td>{$row['size']}</td>
                            <td>{$row['price_per_sqft']}</td>
                            <td>{$row['stock_qty_sqft']}</td>
                            <td style='color: $status_color;'>$status_text</td>
                            <td><a href='delete_tile.php?id={$row['Id']}' style='border: 1px solid #f44336; color: #f44336; padding: 5px 10px; text-decoration: none; font-size: 0.8rem;'>Delete</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No tiles found in inventory.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>