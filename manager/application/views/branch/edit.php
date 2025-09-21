<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Branch Management
        <small>Add / Edit Branch</small>
      </h1>
    </section>
    
    <section class="content">
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-8">
              <!-- general form elements -->

                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Edit Branch Details</h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="addUser" enctype='multipart/form-data' action="<?php echo base_url() ?>branch/branch_edit_action" method="post" role="form">
					   <input type="hidden" name="branch_id" value="<?php echo set_value('branch_id',$branch_info->id); ?>" required>
					   
					    <input type="hidden" name="user_id" value="<?php echo set_value('user_id',$branch_info->user_id); ?>" required>
					   
                        <div class="box-body">
                            <div class="row">
							   <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="name">Branch Name <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('name',$branch_info->name); ?>" id="name" name="name" maxlength="128">
                                    </div>
                                    
                                </div>
								<!--<div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="name">Branch Email</label>
                                        <input type="email" class="form-control required" value="<?php //echo set_value('email',$branch_info->branch_email); ?>" id="email" name="email" maxlength="128">
                                    </div>
                                    
                                </div>-->
                               <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="mobile">Mobile <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('mobile',$branch_info->mobile); ?>" id="mobile" name="mobile" maxlength="128">
                                    </div>
                                    
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <input type="text" class="form-control" id="address" value="<?php echo set_value('address',$branch_info->address); ?>" name="address" maxlength="128">
                                    </div>
                                </div>
                              	<div class="col-md-6">
                                    <div class="form-group">
                                        <label for="address">Status</label>
                                        <select name="status" id="status" class="form-control valid" aria-invalid="false">
                                            <option value="1" <?php if($branch_info->status == '1'){ echo 'Selected'; } ?> >Enable</option>
                                            <option value="0" <?php if($branch_info->status == '0'){ echo 'Selected'; } ?> >Disable</option>
                                        </select>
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