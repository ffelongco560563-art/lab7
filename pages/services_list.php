<?php
include "../db.php";

/* ============================
   SOFT DELETE (Deactivate) 
   ============================ */
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    // Soft delete (set is_active to 0)
    mysqli_query($conn, "UPDATE services SET is_active=0 WHERE service_id=$delete_id");
    
    // Redirect to clean the URL
    header("Location: services_list.php");
    exit;
}

/* ============================
   FETCH ALL SERVICES
   ============================ */
$result = mysqli_query($conn, "SELECT * FROM services ORDER BY service_id DESC");
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Services List</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .container { padding: 20px; max-width: 1200px; margin: auto; text-align: center; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-top: 20px; }
        .data-table th { background: #000000; color: white; text-align: left; padding: 15px; text-transform: uppercase; }
        .data-table td { padding: 15px; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .action-link { color: #2563eb; text-decoration: none; font-weight: 600; }
        .deactivate-link { color: #dc2626; text-decoration: none; font-weight: 600; margin-left: 10px; }
        .btn-new { background: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; float: right; }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .active { background: #dcfce7; color: #166534; }
        .inactive { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
<?php include "../nav.php"; ?>

<div class="container">
    <div style="overflow: hidden; margin-bottom: 20px;">
        <h2 class="page-title" style="float: left; margin: 0;">SERVICES</h2>
        <a href="services_add.php" class="btn-new">+ Add New Service</a>
    </div>

    <table class="data-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Service Name</th>
          <th>Hourly Rate</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><strong>#<?php echo $row['service_id']; ?></strong></td>
            <td><?php echo $row['service_name']; ?></td>
            <td>₱<?php echo number_format($row['hourly_rate'], 2); ?></td>
            <td>
                <?php if($row['is_active'] == 1): ?>
                    <span class="status-badge active">Active</span>
                <?php else: ?>
                    <span class="status-badge inactive">Inactive</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="services_edit.php?id=<?php echo $row['service_id']; ?>" class="action-link">Edit</a>

                <?php if ($row['is_active'] == 1): ?>
                    <span style="color: #e5e7eb;">|</span>
                    <a href="services_list.php?delete_id=<?php echo $row['service_id']; ?>" 
                       class="deactivate-link" 
                       onclick="return confirm('Deactivate this service?')">
                       Deactivate
                    </a>
                <?php endif; ?>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
</div>
</body>
</html>