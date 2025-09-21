 <?php include('header.php'); ?>
 <?php
  //connect to the database
  include('db.php');
  // Check if the search form is submitted
  if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $galleryArr = array();
    $query = "SELECT * FROM tbl_ssy_members WHERE card_number LIKE '%" . $conn->real_escape_string($search) . "%'";
    $result = $conn->query($query);
    if (!$result) {
      die("Query failed: " . $conn->error);
    } else {
      // Fetch gallery info single row
      $memberInfo = $result->fetch_assoc();
    }

    // Fetch gallery images based on the gallery name
    if (!empty($memberInfo)) {
      $member_id = $memberInfo['id'];
      $query1 = "SELECT * FROM tbl_ssy_members_gallary WHERE member_id = '" . $member_id . "'";
      $result = $conn->query($query1);
      if (!$result) {
        die("Query failed: " . $conn->error);
      } else {
        $galleryImages = $result->fetch_all(MYSQLI_ASSOC);
      }
      $galleryArr = array(
        'memberInfo' => $memberInfo,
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
             <h2>Search </h2>
             <p>Search Public Helping Card Details</p>
           </div>
         </div>
       </div>
     </div>
     <nav>
       <div class="container">
         <ol>
           <li><a href="index.html">Home</a></li>
           <li>Search </li>
         </ol>
       </div>
     </nav>
   </div><!-- End Breadcrumbs -->

   <!-- ======= Search Section ======= -->

   <section id="contact" class="contact" style="padding: 0px;">
     <div class="container aos-init aos-animate" data-aos="fade-up">

       <div class="section-header" style="padding-bottom:5px;">
         <form action="" method="POST" name="search" role="form" class="php-email-form2">
           <div class="row justify-content-center">
             <div class="col-md-8">
               <div class="input-group mb-3">
                 <span class="input-group-text" id="search-addon">
                   <i class="bi bi-search"></i>
                 </span>
                 <input value="<?php if (!empty($search)) {
                                  echo $search;
                                } ?>" type="text" name="search" class="form-control" id="search" placeholder="Search By card number" required aria-label="Search" aria-describedby="search-addon">
                 <button class="btn btn-primary" type="submit">Search</button>
               </div>
             </div>
            <h2>Public Helping Card Yojana</h2>

           </div>
         </form>
         <!-- <p>Nulla dolorum nulla nesciunt rerum facere sed ut inventore quam porro nihil id ratione ea sunt quis dolorem dolore earum</p> -->
       </div>


     </div>
   </section>
   <?php if (!empty($galleryArr['memberInfo'])) { ?>
     <section id="blog" class="blog" style="padding-top: 0px;">
       <div class="container aos-init aos-animate" data-aos="fade-up">
         <div class="row justify-content-center">
           <div class="col-lg-12">
             <div class="card mb-8 shadow-sm">
               <div class="card-body">
                 <div class="d-flex align-items-center mb-8">
                   <img src="<?php echo 'manager/images/members/' . $galleryArr['memberInfo']['image_url']; ?>" class="rounded-circle flex-shrink-0 me-4" alt="" style="width: 100px; height: 100px; object-fit: cover;">
                    <P style="position: absolute;margin-top: 148px;">
                      <b>Code </b> <?php if(!empty($galleryArr['memberInfo']['employee_code'])){ echo $galleryArr['memberInfo']['employee_code'] .'/'.$galleryArr['memberInfo']['operator_code']; } ?>
                     </p>
                   <div style="margin-left:50px;">
                     <h5 class="mb-1">
                       <strong style="display:inline-block; width:250px;">Name:</strong>
                       <?php echo $galleryArr['memberInfo']['name']; ?>
                     </h5>
                     <p class="mb-1">
                       <strong style="display:inline-block; width:250px;">Age:</strong>
                       <?php echo $galleryArr['memberInfo']['age']; ?>
                     </p>
                     <p class="mb-1">
                       <strong style="display:inline-block; width:250px;">Mobile:</strong>
                       <?php echo $galleryArr['memberInfo']['mobile']; ?>
                     </p>
                     <p class="mb-1">
                       <strong style="display:inline-block; width:250px;">Card No:</strong>
                       <?php echo $galleryArr['memberInfo']['card_number']; ?>
                     </p>
                     <p class="mb-1">
                       <strong style="display:inline-block; width:250px;">Ration/Adhaar/Birth No:</strong>
                       <?php echo $galleryArr['memberInfo']['adhaar_number']; ?>
                     </p>
                     <p class="mb-1">
                       <strong style="display:inline-block; width:250px;">Total Family Members:</strong>
                       <?php echo $galleryArr['memberInfo']['family_members']; ?>
                     </p>
                     <p class="mb-1">
                       <strong style="display:inline-block; width:250px;">Card Validity Date:</strong>
                       <?php echo $galleryArr['memberInfo']['date_of_expiry']; ?>
                     </p>
                     <p class="mb-0">
                       <strong style="display:inline-block; width:250px;">Address:</strong>
                       <?php echo $galleryArr['memberInfo']['address']; ?>
                     </p>
                   </div>
                 </div>
                 <div class="table-responsive">
                   <table class="table table-bordered align-middle">
                     <thead class="table-light">
                       <tr>
                         <th scope="col">Sl No.</th>
                         <th scope="col">Family Member's Name</th>
                         <th scope="col">Sex</th>
                         <th scope="col">Age</th>
                         <th scope="col">Relationship</th>
                         <th scope="col">Ration Card/Adhar Card/Birth Certificate No</th>
                       </tr>
                     </thead>
                     <tbody>
                       <?php
                        $family_detail = json_decode($galleryArr['memberInfo']['family_detail'], true);
                        if (!empty($family_detail) && count($family_detail) > 0) {
                          $i = 1;
                          foreach ($family_detail as $list) { ?>
                           <tr>
                             <th scope="row"><?php echo $i; ?></th>
                             <td><?php echo $list['family_name']; ?></td>
                             <td><?php echo $list['sex']; ?></td>
                             <td><?php echo $list['age']; ?></td>
                             <td><?php echo $list['relation']; ?></td>
                             <td><?php echo $list['adhaar']; ?></td>
                           </tr>
                         <?php $i++;
                          }
                        } else { ?>
                         <tr>
                           <td colspan="6" class="text-center">No Family Member's Found</td>
                         </tr>
                       <?php } ?>
                     </tbody>
                   </table>
                 </div>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
   <?php } else { ?>
    <?php if(!empty($search)){ ?>
     <section id="blog" class="blog" style="padding-top: 0px;">
       <div class="container aos-init aos-animate" data-aos="fade-up">
         <div class="row justify-content-center">
           <div class="col-lg-8">
             <div class="card mb-4 shadow-sm">
               <div class="card-body text-center">
                 <h4 class="mb-0">No Member Found with this card number</h4>
               </div>
             </div>
           </div>
         </div>
       </div>
     </section>
   <?php } } ?>

 </main><!-- End #main -->

 <?php include('footer.php'); ?>