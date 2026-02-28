<?php
include "../db.php";

$booking_id = $_GET['booking_id'];
$booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id=$booking_id"));

$paidRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS paid FROM payments WHERE booking_id=$booking_id"));
$total_paid = $paidRow['paid'];
$balance = $booking['total_cost'] - $total_paid;
$show_success = false;

if (isset($_POST['pay'])) {
  $amount = $_POST['amount_paid'];
  $method = $_POST['method'];

  if ($amount > 0 && $amount <= $balance) {
    mysqli_query($conn, "INSERT INTO payments (booking_id, amount_paid, method) VALUES ($booking_id, $amount, '$method')");
    
    $paidCheck = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS paid FROM payments WHERE booking_id=$booking_id"));
    if (($booking['total_cost'] - $paidCheck['paid']) <= 0.009) {
      mysqli_query($conn, "UPDATE bookings SET status='PAID' WHERE booking_id=$booking_id");
    }
    $show_success = true;
  }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Process Payment</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .form-card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 500px; margin: 40px auto; position: relative; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #374151; }
        .form-group input, .form-group select { width: 100%; padding: 12px; border: 1px solid #000; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { width: 100%; border: none; cursor: pointer; background: #2563eb; color: white; padding: 14px; border-radius: 10px; font-weight: 600; font-size: 16px; }
        
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 1000; }
        .success-box { background: white; padding: 40px; border-radius: 20px; text-align: center; max-width: 300px; animation: popIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55); }
        .checkmark { width: 80px; height: 80px; background: #10b981; color: white; font-size: 50px; line-height: 80px; border-radius: 50%; margin: 0 auto 20px; }
        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        
        .stats-box { background: #f3f4f6; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #2563eb; }
        .stats-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
    </style>
</head>
<body>
<?php include "../nav.php"; ?>

<?php if($show_success): ?>
<div class="overlay">
    <div class="success-box">
        <div class="checkmark">✓</div>
        <h2 style="margin: 0 0 10px;">Confirmed!</h2>
        <p style="color: #6b7280; margin-bottom: 20px;">Payment has been processed successfully.</p>
        <button onclick="window.location.href='bookings_list.php'" class="btn-submit">Done</button>
    </div>
</div>
<?php endif; ?>

<div class="form-card">
    <h2 class="page-title">Process Payment</h2>
    <div class="stats-box">
        <div class="stats-row"><span>Booking:</span> <strong>#<?php echo $booking_id; ?></strong></div>
        <div class="stats-row"><span>Balance:</span> <strong style="color: #b91c1c;">₱<?php echo number_format($balance,2); ?></strong></div>
    </div>

    <form method="post" onsubmit="return confirm('Confirm payment of ₱' + document.getElementsByName('amount_paid')[0].value + '?')">
        <div class="form-group">
            <label>Amount to Pay (₱)</label>
            <input type="number" name="amount_paid" step="0.01" max="<?php echo $balance; ?>" required placeholder="0.00">
        </div>
        <div class="form-group">
            <label>Method</label>
            <select name="method">
                <option value="CASH">CASH</option>
                <option value="GCASH">GCASH</option>
                <option value="CARD">CARD</option>
            </select>
        </div>
        <button type="submit" name="pay" class="btn-submit">Confirm Payment</button>
    </form>
</div>
</body>
</html>