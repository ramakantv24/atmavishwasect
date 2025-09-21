<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <i class="fa fa-users"></i> Gallery Management
      <small>Add, View Delete</small>
    </h1>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-xs-12 text-right">
        <div class="form-group">
          <a class="btn btn-primary" href="<?php echo base_url(); ?>category/create"><i class="fa fa-plus"></i> Add New</a>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Gallery View</h3>
            <div class="box-tools hidden">

            </div>
          </div><!-- /.box-header -->
          <div class="box-body row">
            <div class="col-md-6">
              <h4> Name : <?php echo $galleryInfo->name; ?></h4>
            </div>
            <div class="col-md-6">
              <h4> Event : <?php echo $galleryInfo->event; ?></h4>
            </div>
            <div class="col-md-12">
              <h3>Images</h3>
              <p>Below are the images for the gallery event: <strong><?php echo $galleryInfo->event; ?></strong></p>
            </div>
          </div>
              <!-- Carousel wrapper -->
              <?php if (!empty($galleryImages)) { ?>
                <div id="galleryCarousel" class="carousel slide" data-ride="carousel">
                  <!-- Indicators -->
                  <ol class="carousel-indicators">
                    <?php foreach ($galleryImages as $idx => $img) { ?>
                      <li data-target="#galleryCarousel" data-slide-to="<?php echo $idx; ?>" <?php if ($idx == 0) echo ' class="active"'; ?>></li>
                    <?php } ?>
                  </ol>
                  <!-- Wrapper for slides -->
                  <div class="carousel-inner">
                    <?php foreach ($galleryImages as $idx => $img) { ?>
                      <div class="item<?php if ($idx == 0) echo ' active'; ?>">
                        <img src="<?php echo base_url() . "uploads/gallery/" . $img->image; ?>" alt="Gallery Image" class="img-responsive img-thumbnail" style="width:100%;">
                      </div>
                    <?php } ?>
                  </div>
                  <!-- Controls -->
                  <a class="left carousel-control" href="#galleryCarousel" data-slide="prev">
                    <span class="glyphicon glyphicon-chevron-left"></span>
                    <span class="sr-only">Previous</span>
                  </a>
                  <a class="right carousel-control" href="#galleryCarousel" data-slide="next">
                    <span class="glyphicon glyphicon-chevron-right"></span>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
              <?php } else { ?>
                <p>No images available</p>
              <?php } ?>


            </div>
          </div><!-- /.box -->
        </div>
      </div>
  </section>
</div>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/common.js" charset="utf-8"></script>