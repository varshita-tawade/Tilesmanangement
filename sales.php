<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <title>New Sale | Luxury Tiles</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #121212; color: #fff; padding: 40px; }
        .sale-form { background: #1e1e1e; padding: 30px; border-radius: 8px; border: 1px solid #333; max-width: 500px; margin: auto; }
        input, select { width: 100%; padding: 12px; margin: 10px 0; background: #000; border: 1px solid #444; color: #fff; border-radius: 4px; box-sizing: border-box; }
        .readonly-input { background: #222 !important; color: #ffd700; font-weight: bold; }
        .btn-submit { width: 100%; background: #ffd700; color: #000; border: none; padding: 15px; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-top: 10px; }
    </style>
</head>
<body>

<div class="sale-form">
    <h2>New Sale Entry</h2>
    <form action="process_sale.php" method="POST">
        <input type="text" name="c_name" placeholder="Customer Name" required>
        <input type="text" name="c_contact" placeholder="Contact Number" required>
        
        <label>Select Tile:</label>
        <select name="tile_id" id="tile_select" onchange="calculateTotal()" required>
            <option value="" data-price="0">-- Choose Tile --</option>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM tiles_master WHERE stock_qty_sqft > 0");
            while($row = mysqli_fetch_assoc($res)) {
                // डेटाबेसमध्ये 'Id' चं 'I' कॅपिटल आहे
                echo "<option value='{$row['Id']}' data-price='{$row['price_per_sqft']}'>{$row['tile_name']} (Stock: {$row['stock_qty_sqft']})</option>";
            }
            ?>
        </select>

        <input type="number" name="qty" id="qty" placeholder="Quantity (Sqft)" oninput="calculateTotal()" required>
        
        <label>Total Amount (₹):</label>
        <input type="number" name="total_amount" id="total_amount" class="readonly-input" readonly>
        
        <input type="number" name="paid_amount" id="paid_amount" placeholder="Paid Amount (₹)" oninput="calculateTotal()" required>
        
        <label>Balance Amount (₹):</label>
        <input type="number" name="balance_amount" id="balance_amount" class="readonly-input" readonly>
        
        <select name="p_mode">
            <option value="Cash">Cash</option>
            <option value="Online">Online / GPay</option>
        </select>

        <button type="submit" name="submit_sale" class="btn-submit">Complete Sale & Generate Bill</button>
    </form>
</div>

<script>
function calculateTotal() {
    var select = document.getElementById("tile_select");
    var price = select.options[select.selectedIndex].getAttribute("data-price");
    var qty = document.getElementById("qty").value;
    var paid = document.getElementById("paid_amount").value;
    
    // Total calculation
    var total = price * qty;
    document.getElementById("total_amount").value = total;
    
    // Balance calculation
    var balance = total - paid;
    document.getElementById("balance_amount").value = balance;
}
</script>

</body>
</html>