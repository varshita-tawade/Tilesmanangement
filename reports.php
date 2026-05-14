<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report | Luxury Tiles</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #000; color: #fff; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #222; padding-bottom: 20px; margin-bottom: 30px; }
        
        .stats-container { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #111; padding: 25px; border-radius: 12px; border: 1px solid #222; text-align: center; }
        .stat-card h3 { color: #888; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; }
        .stat-card p { font-size: 1.8rem; font-weight: bold; color: #ffd700; margin: 0; }

        table { width: 100%; border-collapse: collapse; background: #111; border-radius: 12px; overflow: hidden; border: 1px solid #222; }
        th, td { padding: 18px; text-align: left; border-bottom: 1px solid #222; }
        th { background: #1a1a1a; color: #888; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }
        
        .status-paid { color: #4caf50; font-weight: 600; background: rgba(76, 175, 80, 0.1); padding: 4px 10px; border-radius: 6px; }
        .status-pending { color: #f44336; font-weight: 600; background: rgba(244, 67, 54, 0.1); padding: 4px 10px; border-radius: 6px; }
        
        .back-btn { color: #fff; text-decoration: none; border: 1px solid #444; padding: 10px 20px; border-radius: 30px; font-size: 0.9rem; transition: 0.3s; }
        .back-btn:hover { background: #fff; color: #000; }
        
        .view-link { color: #ffd700; text-decoration: none; font-weight: 600; }
        .view-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Sales & Revenue Report</h1>
        <a href="index.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <?php
    // Fetching overall business statistics
    $total_query = mysqli_query($conn, "SELECT SUM(total_bill) as total, SUM(amount_paid) as paid, SUM(balance_amount) as balance FROM payments p JOIN customers c ON p.customer_id = c.customer_id");
    $totals = mysqli_fetch_assoc($total_query);
    ?>

    <div class="stats-container">
        <div class="stat-card">
            <h3>Total Sales Volume</h3>
            <p>₹ <?php echo number_format($totals['total'] ?? 0); ?></p>
        </div>
        <div class="stat-card">
            <h3>Revenue Collected</h3>
            <p style="color: #4caf50;">₹ <?php echo number_format($totals['paid'] ?? 0); ?></p>
        </div>
        <div class="stat-card">
            <h3>Outstanding Receivables</h3>
            <p style="color: #f44336;">₹ <?php echo number_format($totals['balance'] ?? 0); ?></p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Customer Name</th>
                <th>Total Invoice</th>
                <th>Paid Amount</th>
                <th>Balance Due</th>
                <th>Payment Mode</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Detailed transaction listing
            $sql = "SELECT p.*, c.customer_name 
                    FROM payments p 
                    JOIN customers c ON p.customer_id = c.customer_id 
                    ORDER BY p.payment_date DESC";
            $res = mysqli_query($conn, $sql);

            if(mysqli_num_rows($res) > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $status_class = ($row['balance_amount'] <= 0) ? 'status-paid' : 'status-pending';
                    $status_text = ($row['balance_amount'] <= 0) ? 'COMPLETED' : '₹ ' . number_format($row['balance_amount']);
                    
                    echo "<tr>
                        <td>" . date('d M, Y', strtotime($row['payment_date'])) . "</td>
                        <td style='font-weight: 600;'>" . $row['customer_name'] . "</td>
                        <td>₹ " . number_format($row['amount_paid'] + $row['balance_amount']) . "</td>
                        <td>₹ " . number_format($row['amount_paid']) . "</td>
                        <td><span class='$status_class'>$status_text</span></td>
                        <td>" . strtoupper($row['payment_mode']) . "</td>
                        <td><a href='generate_bill.php?id=" . $row['payment_id'] . "' class='view-link'>View Invoice</a></td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center; color:#888;'>No transaction data available.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>