<?php
include '../components/connect.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
   header('location:admin_login.php');
   exit;
}

// Update payment status
if (isset($_POST['update_payment'])) {
   $order_id = $_POST['order_id'];
   $payment_status = filter_var($_POST['payment_status'], FILTER_SANITIZE_STRING);

   // Check if payment already exists for this order
   $check_payment = $conn->prepare("SELECT * FROM payment WHERE order_id = ?");
   $check_payment->execute([$order_id]);

   if ($check_payment->rowCount() > 0) {
      // If payment exists, update payment status
      $update_payment = $conn->prepare("UPDATE payment SET payment_status = ? WHERE order_id = ?");
      $update_payment->execute([$payment_status, $order_id]);
   } else {
      // Insert payment record only if it doesn't exist
      $insert_payment = $conn->prepare("INSERT INTO payment (order_id, customer_id, amount, payment_date, payment_status, transaction_id) VALUES (?, ?, ?, ?, ?, ?)");
      $insert_payment->execute([
         $order_id,
         $user_id,
         $grand_total,
         date('Y-m-d H:i:s'),
         $payment_status,
         uniqid('TXN')
      ]);
   }

   $message[] = 'Payment status updated!';
}

// Update shipping status
if (isset($_POST['update_shipping'])) {
   $order_id = $_POST['order_id'];
   $shipping_status = filter_var($_POST['shipping_status'], FILTER_SANITIZE_STRING);
   $tracking_number = filter_var($_POST['tracking_number'], FILTER_SANITIZE_STRING);

   // Check if shipping already exists for this order
   $check_shipping = $conn->prepare("SELECT * FROM shipping WHERE order_id = ?");
   $check_shipping->execute([$order_id]);

   if ($check_shipping->rowCount() > 0) {
      // Update shipping
      $update_shipping = $conn->prepare("UPDATE shipping SET status = ?, tracking_number = ?, shipping_date = ? WHERE order_id = ?");
      $update_shipping->execute([$shipping_status, $tracking_number, date('Y-m-d H:i:s'), $order_id]);
   } else {
      // Insert new shipping record
      $insert_shipping = $conn->prepare("INSERT INTO shipping (order_id, status, tracking_number) VALUES (?, ?, ?)");
      $insert_shipping->execute([$order_id, $shipping_status, $tracking_number]);
   }

   $message[] = 'Shipping status updated!';
}

// Delete order and related entries
if (isset($_GET['delete'])) {
   $delete_id = $_GET['delete'];
   $conn->prepare("DELETE FROM payment WHERE order_id = ?")->execute([$delete_id]);
   $conn->prepare("DELETE FROM shipping WHERE order_id = ?")->execute([$delete_id]);
   $conn->prepare("DELETE FROM orders WHERE id = ?")->execute([$delete_id]);
   header('location:placed_orders.php');
   exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Placed Orders</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="../css/admin_style.css">
</head>
<body>

<?php include '../components/admin_header.php'; ?>

<section class="orders">
   <h1 class="heading">Placed Orders</h1>

   <div class="box-container">
   <?php
      // Fetch orders with payment and shipping info
      $select_orders = $conn->prepare("SELECT 
         o.id, o.name, o.number, o.address, o.total_products, o.total_price, o.method, o.placed_on, 
         p.payment_status, 
         s.status AS shipping_status, 
         s.tracking_number 
         FROM orders o
         LEFT JOIN payment p ON o.id = p.order_id
         LEFT JOIN shipping s ON o.id = s.order_id
         GROUP BY o.id
         ORDER BY o.id DESC
      ");
      $select_orders->execute();

      if ($select_orders->rowCount() > 0) {
         while ($fetch = $select_orders->fetch(PDO::FETCH_ASSOC)) {
   ?>
   <div class="box">
      <p>Placed On: <span><?= $fetch['placed_on']; ?></span></p>
      <p>Name: <span><?= $fetch['name']; ?></span></p>
      <p>Number: <span><?= $fetch['number']; ?></span></p>
      <p>Address: <span><?= $fetch['address']; ?></span></p>
      <p>Products: <span><?= $fetch['total_products']; ?></span></p>
      <p>Total Price: <span>$<?= $fetch['total_price']; ?></span></p>
      <p>Payment Method: <span><?= $fetch['method']; ?></span></p>

      <form action="" method="post">
         <input type="hidden" name="order_id" value="<?= $fetch['id']; ?>">
         <p><label>Payment Status:</label></p>
         <select name="payment_status" class="select">
            <option selected disabled><?= $fetch['payment_status'] ?? 'Not set'; ?></option>
            <option value="pending">Pending</option>
            <option value="Completed">Completed</option>
         </select>
         <input type="submit" name="update_payment" class="option-btn" value="Update Payment">
      </form>

      <form action="" method="post" style="margin-top: 1rem;">
         <input type="hidden" name="order_id" value="<?= $fetch['id']; ?>">

         <p><label>Shipping Status:</label></p>
         <select name="shipping_status" class="select">
            <option selected disabled><?= $fetch['shipping_status'] ?? 'Pending'; ?></option>
            <option value="Pending">Pending</option>
            <option value="Shipped">Shipped</option>
            <option value="Delivered">Delivered</option>
         </select>

         <p><label>Tracking Number:</label></p>
         <input type="text" name="tracking_number" class="box" value="<?= $fetch['tracking_number'] ?? ''; ?>" placeholder="Enter tracking number">

         <input type="submit" name="update_shipping" class="option-btn" value="Update Shipping">
      </form>

      <a href="placed_orders.php?delete=<?= $fetch['id']; ?>" class="delete-btn" onclick="return confirm('Delete this order and all related info?');">Delete</a>
   </div>
   <?php
         }
      } else {
         echo '<p class="empty">No orders placed yet!</p>';
      }
   ?>
   </div>
</section>

<script src="../js/admin_script.js"></script>
</body>
</html>
