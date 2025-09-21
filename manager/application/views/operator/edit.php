<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Operator Management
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
                        <h3 class="box-title">Edit Operator Details</h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="addUser" enctype='multipart/form-data' action="<?php echo base_url() ?>operator/editEmployeeRequest" method="post" role="form">
                        <div class="box-body">
                            <div class="row">
                            <div class="col-md-12">                                
                                    <div class="form-group">
                                        <label for="employee_code">Operator Code</label>
                                        <input type="text" class="form-control required" readonly value="<?php echo set_value('employee_code', $userInfo->employee_code); ?>" id="employee_code" name="employee_code" maxlength="128">
                                    </div>
                                    
                                </div>
                                <div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="hidden" class="form-control required" value="<?php echo set_value('id', $userInfo->id); ?>" id="id" name="id" maxlength="128">
                                        <input type="text" class="form-control required" value="<?php echo set_value('name', $userInfo->name); ?>" id="name" name="name" maxlength="128">
                                    </div>
                                    
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="designation">Designation</label>
                                        <input type="text" class="form-control required" id="designation" value="<?php echo set_value('designation', $userInfo->designation); ?>" name="designation" maxlength="128">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="mobile">Mobile</label>
                                        <input type="text" class="form-control required"  value="<?php echo set_value('mobile', $userInfo->mobile); ?>" id="mobile" name="mobile" discount="20">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="blood_group">Blood Group</label>
                                        <select name="blood_group" id="blood_group" class="form-control">
                                            <option <?php echo $userInfo->blood_group == "A+" ? "selected" : "" ?> value="A+">A+</option>
                                            <option <?php echo $userInfo->blood_group == "A-" ? "selected" : "" ?> value="A-">A-</option>
                                            <option <?php echo $userInfo->blood_group == "B+" ? "selected" : "" ?> value="B+">B+</option>
                                            <option <?php echo $userInfo->blood_group == "B-" ? "selected" : "" ?> value="B-">B-</option>
                                            <option <?php echo $userInfo->blood_group == "O+" ? "selected" : "" ?> value="O+">O+</option>
                                            <option <?php echo $userInfo->blood_group == "O-" ? "selected" : "" ?> value="O-">O-</option>
                                            <option <?php echo $userInfo->blood_group == "AB+" ? "selected" : "" ?> value="AB+">AB+</option>
                                            <option <?php echo $userInfo->blood_group == "AB-" ? "selected" : "" ?> value="AB-">AB-</option>

                                        </select>
                                    </div>
                                </div>
                                
                            </div>

                            <div class="row">
							   <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="is_active">Branch</label>
                                        <select name="branch_id" id="branch_id" class="form-control" required>
                                            <option value="">-Select-</option>
											<?php if(isset($branch_list)) { ?>
												<?php foreach($branch_list as $branchList) { ?>
												    <?php if($branchList->id==$userInfo->branch_id) { ?>
													   <option value="<?php echo $branchList->id;?>" selected><?php echo $branchList->name;?></option> 
													<?php }else{?>
													   <option value="<?php echo $branchList->id;?>"><?php echo $branchList->name;?></option> 
													<?php } ?>
												<?php } ?>
											<?php } ?>
										</select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="mobile">Operator Image</label>
                                        <input type="file" class="form-control"  value="<?php echo set_value('employee_photo'); ?>" id="employee_photo" name="employee_photo" discount="20">

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="mobile">Adhaar Number</label>
                                        <input type="text" class="form-control required"  value="<?php echo set_value('adhaar_no', $userInfo->adhaar_no); ?>" id="adhaar_no" name="adhaar_no">

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="is_active">Status</label>
                                        <select name="is_active" id="is_active" class="form-control">
                                            <option <?php echo $userInfo->is_active == "1" ? "selected" : "" ?> value="1">Working</option>
                                            <option <?php echo $userInfo->is_active == "0" ? "selected" : "" ?> value="0">Non Working</option>                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <input type="text" class="form-control required"  value="<?php echo set_value('address', $userInfo->address); ?>" id="address" name="address">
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