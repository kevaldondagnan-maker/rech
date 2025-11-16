<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch existing UPI record
$result = mysqli_query($conn, "SELECT * FROM upi_data LIMIT 1");
$upi_data = mysqli_fetch_assoc($result);

// Handle add/update logic
if (isset($_POST['submit'])) {
    $upi_id = $_POST['upi_id'];
    $type = $_POST['type'];

    if ($upi_data) {
        // Update existing record
        $update = "UPDATE upi_data SET upi_id='$upi_id', type='$type' WHERE id={$upi_data['id']}";
        if (mysqli_query($conn, $update)) {
            $success = "UPI details updated successfully!";
            $upi_data['upi_id'] = $upi_id;
            $upi_data['type'] = $type;
        } else {
            $error = "Error updating data: " . mysqli_error($conn);
        }
    } else {
        // Insert new record
        $insert = "INSERT INTO upi_data (upi_id, type) VALUES ('$upi_id', '$type')";
        if (mysqli_query($conn, $insert)) {
            $success = "UPI details added successfully!";
            $upi_data = ['upi_id' => $upi_id, 'type' => $type];
        } else {
            $error = "Error adding data: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f7fc;
  display: flex; justify-content: center; align-items: center;
  height: 100vh;
}
.container {
  background: white;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
  width: 380px;
}
h2 { text-align: center; margin-bottom: 20px; }
input[type=text] {
  width: 100%; padding: 10px; margin-top: 10px;
  border: 1px solid #ccc; border-radius: 5px;
}
.radio-group { margin-top: 20px; }
.radio-group label { display: block; margin: 5px 0; }
button {
  width: 100%; padding: 10px; margin-top: 20px;
  background: #2575fc; color: white; border: none;
  border-radius: 5px; cursor: pointer; font-weight: bold;
}
.success { color: green; text-align: center; }
.error { color: red; text-align: center; }
.logout { text-align: center; margin-top: 10px; }
a { color: #2575fc; text-decoration: none; }
</style>
</head>
<body>
<div class="container">
  <h2>UPI Management</h2>
  <form method="post">
    <input type="text" name="upi_id" placeholder="Enter UPI ID"
           value="<?php echo isset($upi_data['upi_id']) ? htmlspecialchars($upi_data['upi_id']) : ''; ?>" required>
    
    <div class="radio-group">
      <label><input type="radio" name="type" value="0" <?php if(isset($upi_data['type']) && $upi_data['type']==0) echo 'checked'; ?>> PhonePe</label>
      <label><input type="radio" name="type" value="1" <?php if(isset($upi_data['type']) && $upi_data['type']==1) echo 'checked'; ?>> GPay</label>
      <label><input type="radio" name="type" value="2" <?php if(isset($upi_data['type']) && $upi_data['type']==2) echo 'checked'; ?>> Paytm</label>
    </div>

    <button type="submit" name="submit">
      <?php echo $upi_data ? 'Update UPI Details' : 'Save UPI Details'; ?>
    </button>
  </form>

  <?php
    if (isset($success)) echo "<div class='success'>$success</div>";
    if (isset($error)) echo "<div class='error'>$error</div>";
  ?>

  <div class="logout"><a href="logout.php">Logout</a></div>
</div>
</body>
</html>
