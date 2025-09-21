<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-users"></i> Update Employee
        <small>Add / Edit Employee</small>
      </h1>
    </section>
    
    <section class="content">
    
        <div class="row">
            <!-- left column -->
            <div class="col-md-8">
              <!-- general form elements -->
                
                
                
                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Enter Employee Details</h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="addUser" enctype='multipart/form-data' action="<?php echo base_url() ?>branch-employee/update_employee_action" method="post" role="form">
                        <div class="box-body">
                            <div class="row">
							   <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="is_active">Select Employee</label>
                                        <select name="employee_id" id="employee_id" class="form-control" required>
                                            <option value="">-Select-</option>
											<?php if(isset($emp_list)) { ?>
												<?php foreach($emp_list as $empList) { ?>
													<option value="<?php echo $empList->id;?>"><?php echo $empList->name;?></option>
												<?php } ?>
											<?php } ?>
										</select>
                                    </div>
                                </div>
								<div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="name">Email</label>
                                        <input type="email" class="form-control required" value="<?php echo set_value('email'); ?>" id="email" name="email" maxlength="128">
                                    </div>
                                    
                                </div>
								<div class="col-md-6">                                
                                    <div class="form-group">
                                        <label for="name">Password</label>
                                        <input type="password" class="form-control required" value="<?php echo set_value('password'); ?>" id="password" name="password" maxlength="128">
                                    </div>
                                    
                                </div>
								 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="is_active">Branch</label>
                                        <select name="branch_id" id="branch_id" class="form-control" required>
                                            <option value="">-Select-</option>
											<?php if(isset($branch_list)) { ?>
												<?php foreach($branch_list as $branchList) { ?>
													<option value="<?php echo $branchList->id;?>"><?php echo $branchList->name;?></option>
												<?php } ?>
											<?php } ?>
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