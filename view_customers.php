<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>Customer Records | Luxury Tiles</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #000; color: #fff; padding: 40px; }
        .header { display: flex; justify-content: space-between; border-bottom: 1px solid #222; padding-bottom: 20px; margin-bottom: 30px; }
        .search-container { margin-bottom: 20px; }
        .search-bar { width: 100%; padding: 12px; background: #111; border: 1px solid #333; color: #fff; border-radius: 5px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; background: #111; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #222; }
        th { background: #1a1a1a; color: #888; text-transform: uppercase; font-size: 0.8rem; }
        .back-btn { color: #888; text-decoration: none; border: 1px solid #444; padding: 8px 15px; border-radius: 20px; }
        .status-badge { background: #222; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; color: #ffd700; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Customer Directory</h1>
        <a href="index.php" class="back-btn">← Dashboard</a>
    </div>

    <div class="search-container">
        <form method="GET">
            <input type="text" name="search" class="search-bar" placeholder="नाव किंवा फोन नंबरने शोधा..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Contact</th>
                <th>Total Business (₹)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // सर्च फिल्टर लॉजिक
            $search = "";
            if(isset($_GET['search'])) {
                $s = mysqli_real_escape_string($conn, $_GET['search']);
                $search = " WHERE customer_name LIKE '%$s%' OR contact_number LIKE '%$s%'";
            }

            // डेटाबेस मधून कस्टमरची लिस्ट काढणे
            $sql = "SELECT * FROM customers $search ORDER BY customer_id DESC";
            $res = mysqli_query($conn, $sql);

            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    echo "<tr>
                        <td>C-" . $row['customer_id'] . "</td>
                        <td>" . $row['customer_name'] . "</td>
                        <td>" . $row['contact_number'] . "</td>
                        <td>₹ " . number_format($row['total_bill']) . "</td>
                        <td><span class='status-badge'>Active</span></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>कोणताही कस्टमर सापडला नाही.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>