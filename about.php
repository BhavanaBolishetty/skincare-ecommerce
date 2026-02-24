<?php

// Database connection
include 'components/connect.php';

// Start session
session_start();

// Get user ID if logged in, else NULL
$user_id = $_SESSION['user_id'] ?? null;

?>

<!DOCTYPE html>
<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About | TrioGlow</title>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<!-- Header -->
<?php include 'components/user_header.php'; ?>


<!-- About Section -->
<section class="about">

   <div class="container">

      <div class="about-content">

         <!-- Image -->
         <div class="image">
            <img src="https://media.licdn.com/dms/image/D4E12AQGQX0iV1JlUyQ/article-cover_image-shrink_600_2000/0/1655571191995?e=2147483647&v=beta&t=x05VoXckn6oovkKl3Z299QXKAzX80u879YKtUO4InYk" alt="TrioGlow Team">
         </div>

         <!-- Text Content -->
         <div class="content">

            <h2 class="section-title">
               About <span>TrioGlow</span>
            </h2>

            <p class="about-text">
               Welcome to <strong>TrioGlow</strong>, your trusted destination for premium skincare products.
               Our mission is to provide high-quality, safe, and effective skincare solutions using natural
               and dermatologist-approved ingredients.
            </p>

            <p class="about-text">
               We believe skincare should be simple, effective, and accessible. Our products are carefully
               selected to help you achieve healthy, glowing skin while maintaining sustainability and quality.
            </p>

            <a href="contact.php" class="btn">
               Contact Us
            </a>

         </div>

      </div>

   </div>

</section>


<!-- Footer -->
<?php include 'components/footer.php'; ?>


<!-- Scripts -->
<script src="js/script.js"></script>

</body>
</html>
