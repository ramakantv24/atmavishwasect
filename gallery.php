 <?php include('header.php'); ?>
 <?php
    //connect to the database
    include('db.php');
    // Fetch gallery images
    $query = "SELECT * FROM tbl_gallary";
    $result = $conn->query($query); 
    if (!$result) {
        die("Query failed: " . $conn->error);
    }else {
        $galleryImages = $result->fetch_all(MYSQLI_ASSOC);
    }
    
?>
 
 <main id="main">

    <!-- ======= Breadcrumbs ======= -->
    <div class="breadcrumbs">
      <div class="page-header d-flex align-items-center" style="background-image: url('');">
        <div class="container position-relative">
          <div class="row d-flex justify-content-center">
            <div class="col-lg-6 text-center">
              <h2>Gallery</h2>
              <p>Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
            </div>
          </div>
        </div>
      </div>
      <nav>
        <div class="container">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li>Gallery</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Breadcrumbs -->

    <!-- ======= Blog Section ======= -->
    <section id="blog" class="blog">
      <div class="container" data-aos="fade-up">

        <div class="row gy-4 posts-list">
        <?php foreach($galleryImages as $img){ ?>
          <div class="col-xl-4 col-md-6">
            <article>

              <div class="post-img">
                <img src="<?php echo 'manager/uploads/gallery/' . $img['image']; ?>" alt="" class="img-fluid">
              </div>

              <p class="post-category"><?php echo $img['name'] ?></p>
              
              <h2 class="title">
                <a href="gallery-details.php?id=<?php echo $img['id'] ?>"><?php echo $img['event'] ?></a>
              </h2>
              

            </article>
          </div><!-- End post list item -->
         <?php } ?>
         

        </div><!-- End blog posts list -->

        <!-- <div class="blog-pagination">
          <ul class="justify-content-center">
            <li><a href="#">1</a></li>
            <li class="active"><a href="#">2</a></li>
            <li><a href="#">3</a></li>
          </ul>
        </div> --> <!-- End blog pagination -->

      </div>
    </section><!-- End Blog Section -->

  </main><!-- End #main -->

   <?php include('footer.php'); ?>