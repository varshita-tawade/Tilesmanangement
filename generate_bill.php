<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('db_connect.php');

if(isset($_GET['id']) && !empty($_GET['id'])) {
    $sale_id = mysqli_real_escape_string($conn, $_GET['id']);

    // SQL Query - इथे तुमच्या टेबलमधील कॉलमची नावे नीट तपासा
    // जर तुमच्या टेबलमध्ये 'payment_id' नसेल तर तिथे 'id' लिहा
    $sql = "SELECT p.*, c.customer_name, c.contact_number, c.total_bill 
            FROM payments p 
            JOIN customers c ON p.customer_id = c.customer_id 
            WHERE p.payment_id = '$sale_id'";
    
    $res = mysqli_query($conn, $sql);

    if($res && mysqli_num_rows($res) > 0) {
        $bill = mysqli_fetch_assoc($res);
    } else {
        // जर रेकॉर्ड सापडला नाही तर एरर दाखवा
        die("<h3>चूक: डेटाबेसमध्ये ID $sale_id चा कोणताही रेकॉर्ड सापडला नाही.</h3>
             <p>कृपया तपासा की 'payments' टेबलमध्ये 'payment_id' नावाचा कॉलम आहे का.</p>
             <a href='index.php'>डॅशबोर्डवर जा</a>");
    }
} else {
    die("<h3>चूक: Invalid Request. बिलाचा ID मिळालेला नाही.</h3>
         <a href='index.php'>डॅशबोर्डवर जा</a>");
}
?>

<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?php echo $bill['customer_name'] ?? 'Customer'; ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f4f4; padding: 20px; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; background: #fff; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); border-radius: 8px; }
        .title { font-size: 32px; font-weight: bold; color: #000; letter-spacing: 1px; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .info-table td { padding: 8px; vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .items-table th { background: #1a1a1a; color: #fff; padding: 12px; text-align: left; text-transform: uppercase; font-size: 13px; }
        .items-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .total-section { margin-top: 30px; text-align: right; line-height: 1.6; }
        .total-section b { font-size: 20px; color: #d9534f; }
        .btn-print { background: #000; color: #fff; padding: 12px 25px; border: none; cursor: pointer; margin-bottom: 20px; border-radius: 5px; font-weight: bold; }
        .btn-print:hover { background: #333; }
        @media print { .btn-print { display: none; } body { background: #fff; padding: 0; } .invoice-box { box-shadow: none; border: none; } }
    </style>
</head>
<body>

<center>
    <button class="btn-print" onclick="window.print()">Print / Save as PDF</button>
    <a href="index.php" class="btn-print" style="text-decoration:none; background:#666;">Back to Home</a>
</center>

<div class="invoice-box">
    <table class="info-table">
        <tr>
            <td class="title">LUXURY TILES</td>
            <td style="text-align: right;">
                <strong>Invoice #:</strong> INV-<?php echo str_pad($bill['payment_id'], 5, '0', STR_PAD_LEFT); ?><br>
                <strong>Date:</strong> <?php echo date('d-M-Y', strtotime($bill['payment_date'])); ?>
            </td>
        </tr>
        <tr style="height: 40px;"><td></td><td></td></tr>
        <tr>
            <td>
                <strong style="color: #888; text-transform: uppercase; font-size: 12px;">Customer Info:</strong><br>
                <span style="font-size: 18px; font-weight: bold;"><?php echo $bill['customer_name']; ?></span><br>
                Contact: <?php echo $bill['contact_number']; ?>
            </td>
            <td style="text-align: right;">
                <strong style="color: #888; text-transform: uppercase; font-size: 12px;">Store Info:</strong><br>
                <strong>Luxury Tiles Admin</strong><br>
                Mumbai, Maharashtra
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: center;">Qty</th>
                <th style="text-align: right;">Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Premium Tile Collection Purchase</td>
                <td style="text-align: center;">1 Unit</td>
                <td style="text-align: right;">₹ <?php echo number_format($bill['total_bill'], 2); ?></td>
            </tr>
        </tbody>
    </table>

    <div class="total-section">
        <p>Sub Total: ₹ <?php echo number_format($bill['total_bill'], 2); ?></p>
        <p>Paid Amount: ₹ <?php echo number_format($bill['amount_paid'], 2); ?></p>
        <p><b>Balance Due: ₹ <?php echo number_format($bill['balance_amount'], 2); ?></b></p>
    </div>

    <hr style="border: 0; border-top: 1px solid #eee; margin-top: 40px;">
    <p style="text-align: center; color: #888; font-size: 12px;">हे संगणक जनरेट केलेले बिल आहे. स्वाक्षरीची आवश्यकता नाही.</p>
</div>

</body>
</html>