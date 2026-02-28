<?php
include "../db.php";
$message = "";
$show_success = false;

if (isset($_POST['assign'])) {
    $booking_id = $_POST['booking_id'];
    $tool_id = $_POST['tool_id'];
    $qty = $_POST['qty_used'];
    $toolRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity_available FROM tools WHERE tool_id=$tool_id"));

    if ($qty > $toolRow['quantity_available']) {
        $message = "Not enough available tools!";
    } else {
        mysqli_query($conn, "INSERT INTO booking_tools (booking_id, tool_id, qty_used) VALUES ($booking_id, $tool_id, $qty)");
        mysqli_query($conn, "UPDATE tools SET quantity_available = quantity_available - $qty WHERE tool_id=$tool_id");
        $show_success = true;
    }
}
$tools = mysqli_query($conn, "SELECT * FROM tools ORDER BY tool_name ASC");
$bookings = mysqli_query($conn, "SELECT booking_id FROM bookings ORDER BY booking_id DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory Management</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .container { padding: 20px; max-width: 1200px; margin: auto; }
        
        .list-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .page-title { 
            margin: 0; 
            font-size: 28px; 
            font-weight: 700; 
            color: #111827; 
            text-transform: uppercase; 
        }

        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 40px; }
        .data-table th { background: #111827; color: white; text-align: left; padding: 15px; text-transform: uppercase; font-size: 13px; }
        .data-table td { padding: 15px; border-bottom: 1px solid #e5e7eb; text-align: left; color: #374151; }
        
        .form-card { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 500px; margin: 20px auto; }
        .section-subtitle { font-size: 20px; font-weight: 700; color: #111827; margin-bottom: 15px; text-transform: uppercase; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 5px; color: #374151; }
        .form-group select, .form-group input { width: 100%; padding: 12px; border: 1px solid #000; border-radius: 8px; box-sizing: border-box; }
        
        .btn-submit { width: 100%; background: #2563eb; color: white; padding: 14px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 16px; }

        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 1000; }
        .success-box { background: white; padding: 40px; border-radius: 20px; text-align: center; max-width: 300px; animation: popIn 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55); }
        .checkmark { width: 80px; height: 80px; background: #10b981; color: white; font-size: 50px; line-height: 80px; border-radius: 50%; margin: 0 auto 20px; }
        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body>
<?php include "../nav.php"; ?>

<?php if($show_success): ?>
<div class="overlay">
    <div class="success-box">
        <div class="checkmark">✓</div>
        <h2 style="margin: 0 0 10px;">Assigned!</h2>
        <p style="color: #6b7280; margin-bottom: 20px;">Tool has been assigned to the booking.</p>
        <button onclick="window.location.href='tools_list_assign.php'" class="btn-submit">Done</button>
    </div>
</div>
<?php endif; ?>

<div class="container">
    <div class="list-header">
        <h2 class="page-title">INVENTORY</h2>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Tool Name</th>
                <th>Total Stock</th>
                <th>Available</th>
            </tr>
        </thead>
        <tbody>
            <?php while($t = mysqli_fetch_assoc($tools)) { ?>
            <tr>
                <td><strong><?php echo $t['tool_name']; ?></strong></td>
                <td><?php echo $t['quantity_total']; ?></td>
                <td><?php echo $t['quantity_available']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="form-card">
        <h3 class="section-subtitle">Assign Tool to Booking</h3>
        
        <?php if($message): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #fecaca; font-size: 14px;">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="post" onsubmit="return confirm('Assign this tool to the selected booking?')">
            <div class="form-group">
                <label>Select Booking</label>
                <select name="booking_id">
                    <?php mysqli_data_seek($bookings, 0); while($b = mysqli_fetch_assoc($bookings)) { ?>
                        <option value="<?php echo $b['booking_id']; ?>">Booking #<?php echo $b['booking_id']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Select Tool</label>
                <select name="tool_id">
                    <?php mysqli_data_seek($tools, 0); while($t2 = mysqli_fetch_assoc($tools)) { ?>
                        <option value="<?php echo $t2['tool_id']; ?>"><?php echo $t2['tool_name']; ?> (<?php echo $t2['quantity_available']; ?> avail)</option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label>Quantity to Use</label>
                <input type="number" name="qty_used" min="1" value="1" required>
            </div>
            <button type="submit" name="assign" class="btn-submit">Confirm Assignment</button>
        </form>
    </div>
</div>
</body>
</html>