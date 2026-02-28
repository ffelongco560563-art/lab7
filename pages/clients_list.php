<?php
include "../db.php";
$result = mysqli_query($conn, "SELECT * FROM clients ORDER BY client_id ASC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Clients List</title>
  <link rel="stylesheet" href="../styles.css">
  <style>
    .container { padding: 20px; max-width: 1200px; margin: auto; text-align: center; }
    .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-top: 20px; }
    .data-table th { background: #000000; color: white; text-align: left; padding: 15px; text-transform: uppercase; }
    .data-table td { padding: 15px; border-bottom: 1px solid #e5e7eb; text-align: left; color: #374151; }
    .action-link { color: #2563eb; text-decoration: none; font-weight: 600; }
    .btn-new { background: #2563eb; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; float: right; }
    
    .page-title { float: left; margin: 0; font-size: 28px; font-weight: 700; color: #111827; }
  </style>
</head>
<body>
<?php include "../nav.php"; ?>

<div class="container">
  <div style="overflow: hidden; margin-bottom: 20px;">
    <h2 class="page-title">CLIENTS</h2>
    <a href="clients_add.php" class="btn-new">+ Add New Client</a>
  </div>

  <table class="data-table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><strong>#<?php echo $row['client_id']; ?></strong></td>
          <td><?php echo $row['full_name']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['phone']; ?></td>
          <td><?php echo $row['address']; ?></td>
          <td>
            <a href="clients_edit.php?id=<?php echo $row['client_id']; ?>" class="action-link">Edit</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</body>
</html>