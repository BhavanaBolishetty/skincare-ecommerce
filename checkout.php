<?php
include 'components/connect.php';
session_start();

if (isset($_SESSION['user_id'])) {
   $user_id = $_SESSION['user_id'];
} else {
   $user_id = '';
   header('location:user_login.php');
   exit();
}

if (isset($_POST['order'])) {
   $name = $_POST['name'];
   $number = $_POST['number'];
   $email = $_POST['email'];
   $method = $_POST['method'];
   $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
   $total_products = '';
   $total_price = 0;

   $cart_items = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
   $cart_items->execute([$user_id]);

   if ($cart_items->rowCount() > 0) {
      while ($cart_item = $cart_items->fetch(PDO::FETCH_ASSOC)) {
         $total_products .= $cart_item['name'] . ' (' . $cart_item['quantity'] . ') - ';
         $sub_total = $cart_item['price'] * $cart_item['quantity'];
         $total_price += $sub_total;
      }

      // Insert into orders
      $insert_order = $conn->prepare("INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $total_price]);
      $order_id = $conn->lastInsertId();

      // Insert payment
      $insert_payment = $conn->prepare("INSERT INTO payment (order_id, customer_id, amount, payment_date, payment_status, transaction_id) VALUES (?, ?, ?, ?, ?, ?)");
      $insert_payment->execute([
         $order_id,
         $user_id,
         $total_price,
         date('Y-m-d H:i:s'),
         'Pending',
         uniqid('TXN')
      ]);

      // Insert shipping
      $insert_shipping = $conn->prepare("INSERT INTO shipping (order_id, customer_id, status, shipping_date, shipping_address) VALUES (?, ?, ?, ?, ?)");
      $insert_shipping->execute([$order_id, $user_id, 'Pending', date('Y-m-d H:i:s'), $address]);

      // Decrease stock for each purchased product
      $cart_items = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
      $cart_items->execute([$user_id]);

      while ($item = $cart_items->fetch(PDO::FETCH_ASSOC)) {
         $product_id = $item['pid']; // assuming 'pid' is product ID in cart table
         $quantity_ordered = $item['quantity'];

         // Decrease product stock if enough stock exists
         $update_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
         $update_stock->execute([$quantity_ordered, $product_id, $quantity_ordered]);
      }

      // Clear cart
      $delete_cart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
      $delete_cart->execute([$user_id]);

      $message[] = 'Order placed successfully!';
   } else {
      $message[] = 'Your cart is empty!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Checkout</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="checkout-orders">
   <h1 class="heading">Complete Your Order</h1>

   <form action="" method="post" id="checkout-form">
      <div class="display-orders">
         <?php
         $grand_total = 0;
         $select_cart = $conn->prepare("SELECT * FROM cart WHERE user_id = ?");
         $select_cart->execute([$user_id]);
         if ($select_cart->rowCount() > 0) {
            while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
               $total_price = $fetch_cart['price'] * $fetch_cart['quantity'];
               $grand_total += $total_price;
         ?>
         <p><?= $fetch_cart['name']; ?> <span>(<?= $fetch_cart['price']; ?> x <?= $fetch_cart['quantity']; ?>)</span></p>
         <?php
            }
         } else {
            echo '<p class="empty">Your cart is empty!</p>';
         }
         ?>
         <div class="grand-total">Grand Total: <span>$<?= $grand_total; ?></span></div>
      </div>

      <div class="flex">
         <div class="inputBox"><span>Your Name:</span><input type="text" name="name" placeholder="Enter your name" class="box" required></div>
         <div class="inputBox"><span>Your Phone Number:</span><input type="number" name="number" placeholder="Enter your number" class="box" required></div>
         <div class="inputBox"><span>Your Email:</span><input type="email" name="email" placeholder="Enter your email" class="box" required></div>
         <div class="inputBox">
            <span>Payment Method:</span>
            <select name="method" class="box" id="payment-method" required>
               <option value="cash on delivery">Cash on Delivery</option>
               <option value="credit card">Credit Card</option>
               <option value="debit card">Debit Card</option>
            </select>
         </div>

         <!-- Fake credit card fields for demo -->
         <div class="inputBox fake-card" style="display:none;">
            <span>Card Number:</span>
            <input type="text" placeholder="1234 5678 1234 5678" class="box">
         </div>
         <div class="inputBox fake-card" style="display:none;">
            <span>Expiry Date:</span>
            <input type="text" placeholder="MM/YY" class="box">
         </div>
         <div class="inputBox fake-card" style="display:none;">
            <span>CVV:</span>
            <input type="text" placeholder="123" class="box">
         </div>

         <div class="inputBox">
            <span>Your Address:</span>
            <textarea name="address" class="box" required placeholder="Enter your address" cols="30" rows="5"></textarea>
         </div>
      </div>

      <input type="submit" name="order" class="btn" value="Place Order">
   </form>
</section>

<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>

<script>
   const paymentSelect = document.getElementById('payment-method');
   const cardFields = document.querySelectorAll('.fake-card');

   paymentSelect.addEventListener('change', () => {
      if (paymentSelect.value === 'credit card' || paymentSelect.value === 'debit card') {
         cardFields.forEach(field => field.style.display = 'block');
      } else {
         cardFields.forEach(field => field.style.display = 'none');
      }
   });
</script>

</body>
</html>
