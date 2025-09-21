<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Tieup Management
        <small>Add / Edit User</small>
      </h1>
    </section>
    
    <section class="content">
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-8">
              <!-- general form elements -->
                
                
                
                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Edit Tieup Details</h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" enctype='multipart/form-data' id="addUser" action="<?php echo base_url() ?>hospital/editHospitalRequest" method="post" role="form">
                        <div class="box-body">
                            <div class="row">
                            <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category">Category</label>
                                        <select name="category" id="category" class="form-control">
                                            <?php 
                                                foreach($categories as $category){
                                                    $selected = slugify($category->name) == slugify($userInfo->category) ? "selected" : "";
                                                    echo "<option ".$selected." value='".$category->name."'>".$category->name."</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="hidden" class="form-control required" value="<?php echo set_value('id', $userInfo->id); ?>" id="id" name="id" maxlength="128">
                                        <input type="text" class="form-control required" value="<?php echo set_value('name', $userInfo->name); ?>" id="name" name="name" maxlength="128" required>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <div class="row">
                            <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="location">Location</label>
                                        <input type="text" class="form-control required" id="location" value="<?php echo set_value('location', $userInfo->location); ?>" name="location" maxlength="128">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="discount">Mobile</label>
                                        <input type="text" class="form-control required"  value="<?php echo set_value('mobile', $userInfo->mobile); ?>" id="mobile" name="mobile" >
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="discount">Discount From (%)</label>
                                        <input type="number" class="form-control required"  value="<?php echo set_value('discount_from', $userInfo->discount_from); ?>" id="discount_from" name="discount_from" discount="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="discount">Discount To (%)</label>
                                        <input type="number" class="form-control required"  value="<?php echo set_value('discount', $userInfo->discount); ?>" id="discount" name="discount" discount="20">
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row">
                            <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="image_url">Image</label>
                                        <input type="file" class="form-control" value="<?php echo set_value('image_url'); ?>" id="image_url" name="image_url" discount="20">

                                    </div>
                                </div>
                            </div>
                            
                        </div><!-- /.box-body -->
    
                        <div class="box-footer">
                            <input type="submit" class="btn btn-primary" value="Submit" />
                            <input type="reset" class="btn btn-default" value="Reset" />
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-4">
                <?php
                    $this->load->helper('form');
                    $error = $this->session->flashdata('error');
                    if($error)
                    {
                ?>
                <div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('error'); ?>                    
                </div>
                <?php } ?>
                <?php  
                    $success = $this->session->flashdata('success');
                    if($success)
                    {
                ?>
                <div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
                <?php } ?>
                
                <div class="row">
                    <div class="col-md-12">
                        <?php echo validation_errors('<div class="alert alert-danger alert-dismissable">', ' <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button></div>'); ?>
                    </div>
                </div>
            </div>
        </div>    
    </section>
    
</div>
<script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script>