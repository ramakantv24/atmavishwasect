 <?php include('header.php'); ?>
 <?php
  //connect to the database
  include('db.php');
  // Fetch gallery images
  if (isset($_GET['id'])) {
    $galleryId = $_GET['id'];
    $galleryArr = array();
    $query = "SELECT * FROM tbl_gallary WHERE id = $galleryId";
    $result = $conn->query($query);
    if (!$result) {
      die("Query failed: " . $conn->error);
    } else {
      // Fetch gallery info single row
      $galleryInfo = $result->fetch_assoc();
    }

    // Fetch gallery images based on the gallery name
    if (!empty($galleryInfo)) {
      $galleryName = $galleryInfo['name'];
      $query1 = "SELECT * FROM tbl_gallary WHERE name = '" . $conn->real_escape_string($galleryName) . "'";
      $result = $conn->query($query1);
      if (!$result) {
        die("Query failed: " . $conn->error);
      } else {
        $galleryImages = $result->fetch_all(MYSQLI_ASSOC);
      }
      $galleryArr = array(
        'galleryInfo' => $galleryInfo,
        'galleryImages' => $galleryImages // Assuming gallery images are also fetched in the same query
      );
      
    }
  } else {
    $galleryArr = [];
  }

  ?>

 <main id="main">

   <!-- ======= Breadcrumbs ======= -->
   <div class="breadcrumbs">
     <div class="page-header d-flex align-items-center" style="background-image: url('');">
       <div class="container position-relative">
         <div class="row d-flex justify-content-center">
           <div class="col-lg-6 text-center">
             <h2>Gallery View</h2>
             <p>Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
           </div>
         </div>
       </div>
     </div>
     <nav>
       <div class="container">
         <ol>
           <li><a href="index.html">Home</a></li>
           <li>Gallery View</li>
         </ol>
       </div>
     </nav>
   </div><!-- End Breadcrumbs -->

   <!-- ======= Blog Section ======= -->
   <!-- ======= Portfolio Details Section ======= -->
   <section id="portfolio-details" class="portfolio-details">
     <div class="container" data-aos="fade-up">

       <div class="position-relative h-100">
         <div class="slides-1 portfolio-details-slider swiper">
           <div class="swiper-wrapper align-items-center">
            <?php if (!empty($galleryArr['galleryImages'])) {
              foreach ($galleryArr['galleryImages'] as $image) { ?>

                <div class="swiper-slide">
                  <img src="<?php echo 'manager/uploads/gallery/' . $image['image']; ?>" alt="">
                </div>
              <?php }
            } ?>

           </div>
           <div class="swiper-pagination"></div>
         </div>
         <div class="swiper-button-prev"></div>
         <div class="swiper-button-next"></div>

       </div>

       <div class="row justify-content-between gy-4 mt-4">

         <div class="col-lg-12">
           <div class="portfolio-description">
             <h2><?php echo $galleryArr['galleryInfo']['name']; ?></h2>
             <p>
              <?php echo $galleryArr['galleryInfo']['event']; ?>
             </p>


           </div>
         </div>



       </div>

     </div>
   </section><!-- End Portfolio Details Section -->


 </main><!-- End #main -->

 <?php include('footer.php'); ?>