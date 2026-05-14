<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('db_connect.php');

if(isset($_POST['submit_sale'])) {
    // फॉर्ममधून आलेला डेटा
    $name = mysqli_real_escape_string($conn, $_POST['c_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['c_contact']);
    $tile_id = $_POST['tile_id'];
    $qty = $_POST['qty'];
    $total_amount = $_POST['total_amount']; 
    $paid_amount = $_POST['paid_amount'];   
    $balance_amount = $_POST['balance_amount']; 
    $mode = $_POST['p_mode'];

    // १. कस्टमर रेकॉर्ड सेव्ह करा
    $ins_cust = "INSERT INTO customers (customer_name, contact_number, total_bill) 
                 VALUES ('$name', '$contact', '$total_amount')";
    
    if(mysqli_query($conn, $ins_cust)) {
        // नवीन कस्टमर आयडी मिळवा
        $new_cust_id = mysqli_insert_id($conn);

        // २. पेमेंट हिस्ट्री आणि बॅलन्स अपडेट करा
        $ins_pay = "INSERT INTO payments (customer_id, amount_paid, balance_amount, payment_mode) 
                    VALUES ('$new_cust_id', '$paid_amount', '$balance_amount', '$mode')";
        
        if(mysqli_query($conn, $ins_pay)) {
            // बिलासाठी पेमेंट आयडी मिळवा
            $last_pay_id = mysqli_insert_id($conn);

            // ३. टाइल्सचा स्टॉक कमी करा
            $upd_stock = "UPDATE tiles_master SET stock_qty_sqft = stock_qty_sqft - $qty WHERE Id = $tile_id";
            mysqli_query($conn, $upd_stock);

            // ४. यशस्वी झाल्यावर अलर्ट द्या आणि थेट बिल पेजवर पाठवा
            echo "<script>
                    alert('विक्री यशस्वी! बिल जनरेट होत आहे...');
                    window.location='generate_bill.php?id=$last_pay_id'; 
                  </script>";
        } else {
            echo "Error in Payment Entry: " . mysqli_error($conn);
        }
    } else {
        echo "Error in Customer Entry: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
}
?>