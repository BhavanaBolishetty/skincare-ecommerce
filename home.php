<?php

include 'components/connect.php';

session_start();

$user_id = $_SESSION['user_id'] ?? '';

include 'components/wishlist_cart.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <title>TrioGlow</title>

   <!-- Swiper CSS -->
   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css"/>

   <!-- Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- Custom CSS -->
   <link rel="stylesheet" href="css/style.css">

</head>

<body>

<!-- HEADER -->
<?php include 'components/user_header.php'; ?>


<!-- HERO SECTION -->
<div class="home-bg">

   <section class="home">

      <div class="swiper home-slider">

         <div class="swiper-wrapper">

            <div class="swiper-slide slide">

               <div class="content">
                  <span>Welcome To</span>
                  <h3>TRIOGLOW</h3>

                  <a href="shop.php" class="btn">
                     Shop Now
                  </a>

               </div>

            </div>

         </div>

         <div class="swiper-pagination"></div>

      </div>

   </section>

</div>


<!-- LATEST PRODUCTS -->
<section class="home-products">

   <h1 class="heading">Latest Products</h1>

   <div class="swiper products-slider">

      <div class="swiper-wrapper">

         <?php

         $select_products = $conn->prepare("SELECT * FROM products LIMIT 6");
         $select_products->execute();

         if ($select_products->rowCount() > 0) {

            while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {

         ?>

         <form action="" method="post" class="swiper-slide slide">

            <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
            <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
            <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
            <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">

            <!-- Icons -->
            <button type="submit" name="add_to_wishlist" class="fas fa-heart"></button>

            <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>

            <!-- Image -->
            <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">

            <!-- Name -->
            <div class="name">
               <?= $fetch_product['name']; ?>
            </div>

            <!-- Price & Qty -->
            <div class="flex">

               <div class="price">
                  $<?= $fetch_product['price']; ?>
               </div>

               <input type="number"
                  name="qty"
                  class="qty"
                  min="1"
                  max="<?= $fetch_product['stock']; ?>"
                  value="1"
                  <?= ($fetch_product['stock'] < 1) ? 'disabled' : ''; ?>>

            </div>

            <!-- Cart Button -->
            <?php if ($fetch_product['stock'] > 0): ?>

               <input type="submit"
                  value="Add to Cart"
                  name="add_to_cart"
                  class="btn">

            <?php else: ?>

               <button class="btn sold-out" disabled>
                  Sold Out
               </button>

            <?php endif; ?>

         </form>

         <?php
            }
         }
         else {
            echo '<p class="empty">No products available</p>';
         }
         ?>

      </div>

      <div class="swiper-pagination"></div>

   </div>

</section>


<!-- WHY TRIOGLOW -->
<section class="deal">

   <h1 class="heading">Why TrioGlow</h1>

   <div class="icons-container">

      <div class="icons">

         <i class="fa fa-spa fa-5x"></i>

         <h3>Natural Ingredients</h3>

         <p>Organic & Dermatologist Approved</p>

      </div>


      <div class="icons">

         <i class="fa fa-user-md fa-5x"></i>

         <h3>Dermatologist Recommended</h3>

         <p>Trusted by Experts</p>

      </div>


      <div class="icons">

         <i class="fa fa-recycle fa-5x"></i>

         <h3>Sustainable Packaging</h3>

         <p>Eco-Friendly Products</p>

      </div>

   </div>

</section>


<!-- FOOTER -->
<?php include 'components/footer.php'; ?>


<!-- Swiper JS -->
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>

<script src="js/script.js"></script>


<!-- Swiper Init -->
<script>

new Swiper(".home-slider", {

   loop: true,

   spaceBetween: 20,

   pagination: {
      el: ".home-slider .swiper-pagination",
      clickable: true
   }

});


new Swiper(".products-slider", {

   loop: true,

   spaceBetween: 20,

   pagination: {
      el: ".products-slider .swiper-pagination",
      clickable: true
   },

   breakpoints: {

      550: { slidesPerView: 2 },

      768: { slidesPerView: 2 },

      1024: { slidesPerView: 3 }

   }

});

</script>


</body>
</html>
