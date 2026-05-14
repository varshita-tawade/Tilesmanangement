<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>Payment History | Luxury Tiles</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #0a0a0a; color: #fff; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #222; padding-bottom: 20px; margin-bottom: 30px; }
        .filter-bar { margin-bottom: 30px; display: flex; gap: 15px; }
        .filter-btn { background: transparent; color: #fff; border: 1px solid #444; padding: 8px 20px; cursor: pointer; border-radius: 20px; transition: 0.3s; text-decoration: none; font-size: 14px; }
        .filter-btn:hover, .filter-btn.active { background: #fff; color: #000; }
        table { width: 100%; border-collapse: collapse; background: #111; border-radius: 5px; overflow: hidden; }
        th, td { padding: 18px; text-align: left; border-bottom: 1px solid #222; }
        th { background: #1a1a1a; text-transform: uppercase; font-size: 0.8rem; color: #888; }
        .status-paid { color: #00ff00; font-weight: bold; }
        .status-pending { color: #ff4d4d; font-weight: bold; }
        .update-btn { background: #fff; color: #000; border: none; padding: 6px 12px; font-weight: bold; cursor: pointer; text-decoration: none; border-radius: 4px; }
        .back-btn { color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="header">
    <h1>Payment Records</h1>
    <a href="index.php" class="back-btn">← Back to Dashboard</a>
</div>

<div class="filter-bar">
    <a href="payments.php" class="filter-btn active">All Records</a>
    <a href="payments.php?filter=pending" class="filter-btn">Pending Dues</a>
    <a href="payments.php?filter=completed" class="filter-btn">Completed</a>
</div>

<table>
    <thead>
        <tr>
            <th>Date</th>
            <th>Customer Name</th>
            <th>Total Bill</th>
            <th>Paid</th>
            <th>Balance</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // फिल्टर लॉजिक
        $filter_query = "";
        if(isset($_GET['filter'])) {
            if($_GET['filter'] == 'pending') $filter_query = " WHERE p.balance_amount > 0";
            if($_GET['filter'] == 'completed') $filter_query = " WHERE p.balance_amount <= 0";
        }

        // डेटाबेस मधून माहिती काढणे
        $sql = "SELECT p.*, c.customer_name, c.total_bill, p.payment_date 
                FROM payments p 
                JOIN customers c ON p.customer_id = c.customer_id 
                $filter_query 
                ORDER BY p.payment_id DESC";
        
        $res = mysqli_query($conn, $sql);

        if(mysqli_num_rows($res) > 0) {
            while($row = mysqli_fetch_assoc($res)) {
                $status_class = ($row['balance_amount'] <= 0) ? "status-paid" : "status-pending";
                $status_text = ($row['balance_amount'] <= 0) ? "PAID" : "PENDING";
                
                echo "<tr>
                    <td>" . date('d-M-Y', strtotime($row['payment_date'])) . "</td>
                    <td>{$row['customer_name']}</td>
                    <td>₹ " . number_format($row['total_bill']) . "</td>
                    <td>₹ " . number_format($row['amount_paid']) . "</td>
                    <td>₹ " . number_format($row['balance_amount']) . "</td>
                    <td class='$status_class'>$status_text</td>
                    <td>";
                
                if($row['balance_amount'] > 0) {
                    echo "<a href='update_payment.php?id={$row['payment_id']}' class='update-btn'>Update</a>";
                } else {
                    echo "-";
                }
                
                echo "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align:center;'>No records found.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>