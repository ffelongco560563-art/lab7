<?php
include "../db.php";
$message = "";

if (isset($_POST['save'])) {
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $hourly_rate = mysqli_real_escape_string($conn, $_POST['hourly_rate']);
    $is_active = $_POST['is_active'];
 
    // Validation
    if ($service_name == "" || $hourly_rate == "") {
        $message = "Service name and hourly rate are required!";
    } else if (!is_numeric($hourly_rate) || $hourly_rate <= 0) {
        $message = "Hourly rate must be a number greater than 0.";
    } else {
        $sql = "INSERT INTO services (service_name, description, hourly_rate, is_active)
                VALUES ('$service_name', '$description', '$hourly_rate', '$is_active')";
        mysqli_query($conn, $sql);
 
        header("Location: services_list.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Service</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        .form-card { 
            background: white; 
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            max-width: 500px; 
            margin: 40px auto; 
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { 
            display: block; 
            font-weight: 600; 
            margin-bottom: 5px; 
            color: #374151; 
        }
        .form-group input, 
        .form-group select, 
        .form-group textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #000000; 
            border-radius: 8px; 
            box-sizing: border-box; 
            font-family: inherit;
        }
        .btn-submit { 
            width: 100%; 
            border: none; 
            cursor: pointer; 
            background: #2563eb; 
            color: white; 
            padding: 14px; 
            border-radius: 10px; 
            font-weight: 600; 
            font-size: 16px; 
            transition: 0.3s; 
        }
        .btn-submit:hover { background: #1d4ed8; }
        .error-msg {
            background: #fee2e2; 
            color: #b91c1c; 
            padding: 10px; 
            border-radius: 8px; 
            margin-bottom: 15px;
            border: 1px solid #fecaca;
            font-size: 14px;
        }
    </style>
</head>
<body>
<?php include "../nav.php"; ?>

<div class="form-card">
    <h2 class="page-title" style="margin-top: 0; margin-bottom: 20px;">Add New Service</h2>
    
    <?php if($message): ?>
        <div class="error-msg"><?php echo $message; ?></div>
    <?php endif; ?>
 
    <form method="post">
        <div class="form-group">
            <label>Service Name*</label>
            <input type="text" name="service_name" placeholder="e.g. Full House Cleaning" required>
        </div>
 
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Brief details about the service"></textarea>
        </div>
 
        <div class="form-group">
            <label>Hourly Rate (₱)*</label>
            <input type="number" step="0.01" name="hourly_rate" placeholder="0.00" required>
        </div>
 
        <div class="form-group">
            <label>Availability Status</label>
            <select name="is_active">
                <option value="1">Active / Available</option>
                <option value="0">Inactive</option>
            </select>
        </div>
 
        <button type="submit" name="save" class="btn-submit">Save Service</button>
    </form>
    
    <p style="text-align: center; margin-top: 15px;">
        <a href="services_list.php" style="color: #6b7280; text-decoration: none; font-size: 14px;">Cancel and Go Back</a>
    </p>
</div>
 
</body>
</html>