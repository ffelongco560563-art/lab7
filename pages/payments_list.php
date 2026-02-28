<?php
include "../db.php";
$sql = "SELECT p.*, b.booking_date, c.full_name FROM payments p 
        JOIN bookings b ON p.booking_id = b.booking_id 
        JOIN clients c ON b.client_id = c.client_id 
        ORDER BY p.payment_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payments List</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .container { padding: 20px; max-width: 1200px; margin: auto; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .data-table th { background: #111827; color: white; text-align: left; padding: 15px; text-transform: uppercase; font-size: 13px; }
        .data-table td { padding: 15px; border-bottom: 1px solid #e5e7eb; text-align: left; } 
        .data-table tr:hover { background: #f9fafb; }
        .amount-cell { font-weight: 600; color: #059669; }
    </style>
</head>
<body>
<?php include "../nav.php"; ?>
<div class="container">
    <h2 class="page-title" style="margin-bottom: 20px;">Payment Transactions</h2>
    <table class="data-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Client</th>
          <th>Booking ID</th>
          <th>Amount</th>
          <th>Method</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while($p = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><strong>#<?php echo $p['payment_id']; ?></strong></td>
            <td><?php echo $p['full_name']; ?></td>
            <td>#<?php echo $p['booking_id']; ?></td>
            <td class="amount-cell">₱<?php echo number_format($p['amount_paid'],2); ?></td>
            <td><?php echo $p['method']; ?></td>
            <td><?php echo $p['payment_date']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
</div>
</body>
</html>