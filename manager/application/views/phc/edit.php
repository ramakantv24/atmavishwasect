<style>
    table th {
        font-size: 11px;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Yojna Member Management
            <small>Add / Edit User</small>
        </h1>
    </section>

    <section class="content">

        <div class="row">
            <!-- left column -->
            <div class="col-md-10">
                <!-- general form elements -->



                <div class="box box-primary">
                    <div class="box-header">
                        <h3 class="box-title">Yojna Member Details</h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="addForm" enctype='multipart/form-data' action="<?php echo base_url() ?>phc/editHospitalRequest" method="post" role="form">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="card_number">Card Number</label>
                                        <input type="hidden" class="form-control required" value="<?php echo set_value('id', $userInfo->id); ?>" id="id" name="id" maxlength="128">
                                        <input type="hidden" class="form-control required" value="<?php echo set_value('family_detail', $userInfo->family_detail); ?>" id="family_detail" name="family_detail" maxlength="128">

                                        <input type="text" class="form-control required" value="<?php echo set_value('card_number', $userInfo->card_number); ?>" id="card_number" name="card_number" maxlength="128">
                                    </div>
                                </div>
                                <!--<div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employee_code">Employee Code</label>
                                        <input type="text" class="form-control required" value="<?php //echo set_value('employee_code', $userInfo->employee_code); ?>" id="employee_code" name="employee_code" maxlength="128">
                                    </div>
                                </div>-->
								<div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gender">Employee Code</label>
                                        <select name="employee_code" id="employee_code" class="form-control required">
                                            <option value="">-Select-</option>
											<?php if(!empty($empRecords)) { ?>
												<?php foreach($empRecords as $empList) { ?>
												    <?php if($empList->employee_code==$userInfo->employee_code) { ?>
													    <option value="<?php echo $empList->employee_code?>" selected><?php echo $empList->name.'-'.$empList->employee_code?></option> 
													<?php }else{ ?>
														<option value="<?php echo $empList->employee_code?>"><?php echo $empList->name.'-'.$empList->employee_code?></option>
													<?php } ?>
												<?php } ?>
											<?php } ?>
                                        </select>
                                    </div>
                                </div>
                                 <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="operator_code">Operator Code</label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('operator_code', $userInfo->operator_code); ?>" id="operator_code" name="operator_code" maxlength="128"  required="required">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('name', $userInfo->name); ?>" id="name" name="name" maxlength="128">
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="taluka">Taluka</label>
                                        <select name="taluka" id="taluka" class="form-control">
                                            <?php
                                            $arr = getTalukaList();
                                            foreach ($arr as $item) {
                                                $cssClass = strpos($userInfo->taluka, strtolower($item)) !== false ? 'selected' : '';
                                                echo '<option ' . $cssClass . '  value="' . $item . '">' . $item . '</option>';
                                            }
                                            ?>

                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="city">District</label>
                                        <!-- <input type="text" class="form-control required" value="<?php echo set_value('city', $userInfo->city); ?>" id="city" name="city" maxlength="128"> -->
										<select name="city" id="city" class="form-control">
                                            <?php
                                            $arr = getDistrictList();
                                            foreach ($arr as $item) {
                                                $cssClass = strpos($userInfo->city, strtolower($item)) !== false ? 'selected' : '';
                                                echo '<option ' . $cssClass . '  value="' . $item . '">' . $item . '</option>';
                                            }
                                            ?>

                                        </select>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="age">Age</label>
                                        <input type="number" class="form-control required" value="<?php echo set_value('age', $userInfo->age); ?>" id="age" name="age" discount="20">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gender">Gender</label>
                                        <select name="gender" id="gender" class="form-control">
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('phone', $userInfo->mobile); ?>" id="phone" name="phone" discount="20">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="adhaar_number">Ration Card/Adhaar Number</label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('adhaar_number', $userInfo->adhaar_number); ?>" id="adhaar_number" name="adhaar_number" discount="20">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="family_members">Total Family Members</label>
                                        <input type="number" class="form-control required" value="<?php echo set_value('family_members', $userInfo->family_members); ?>" id="family_members" name="family_members" discount="20">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_expiry">Date Of Expiry</label>
                                        <?php                           
                                            $d = new DateTime($userInfo->date_of_expiry);
                                            $formatted_date = $d->format('Y-m-d'); // 2003-10-16
                                        ?>
                                        <input type="date" class="form-control required" value="<?php echo set_value('date_of_expiry',  $formatted_date); ?>" id="date_of_expiry" name="date_of_expiry" discount="20">
                                        <em class="text-danger">format (mm/dd/yyyy)</em>
                                    </div>
                                </div>

                               <!-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_expiry">Ration Card No.</label>
                                       
                                        <input type="text" class="form-control required" value="<?php echo set_value('ration_card_no', $userInfo->ration_card_no); ?>" id="ration_card_no" name="ration_card_no" discount="20">
                                    </div>
                                </div> -->
								
								<div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_expiry">Village</label>
                                       
                                        <input type="text" class="form-control required" value="<?php echo set_value('village', $userInfo->village); ?>" id="village" name="village" discount="20">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_expiry">Landmark</label>
                                       
                                        <input type="text" class="form-control required" value="<?php echo set_value('landmark', $userInfo->landmark); ?>" id="landmark" name="landmark" discount="20">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="payment_status">Payment status</label>
                                        <select name="payment_status" id="payment_status" class="form-control">
                                            <option value="">-Select-</option>
                                            <option value="Paid" <?php if(isset($userInfo->payment_status) && $userInfo->payment_status == 'Paid') { echo "selected"; } ?> >Paid</option>
                                            <option value="Balance" <?php if(isset($userInfo->payment_status) && $userInfo->payment_status == 'Balance') { echo "selected"; } ?> >Balance</option>
                                            <option value="Reject" <?php if(isset($userInfo->payment_status) && $userInfo->payment_status == 'Reject') { echo "selected"; } ?> >Reject</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="delevery_date">Delevery date</label>     
                                        <?php                           
                                            $dx = new DateTime($userInfo->delevery_date);
                                            $formatted_date1 = $dx->format('Y-m-d'); // 2003-10-16
                                        ?>                                  
                                        <input type="date" class="form-control required" value="<?php echo set_value('date_of_expiry',  $formatted_date1); ?>" id="delevery_date" name="delevery_date" discount="20">
                                        <em class="text-danger">format (dd/mm/yyyy)</em>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="image_url">Member Image</label>
                                        <input type="file" class="form-control" value="<?php echo set_value('image_url'); ?>" id="image_url" name="image_url" discount="20">

                                    </div>
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Address</label>
                                        <input type="text" class="form-control required" value="<?php echo set_value('address', $userInfo->address); ?>" id="address" name="address">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Family Members List</label>
                                        <table id=familyTable class="table table-bordered table-striped table-condensed">
                                            <thead class="text-uppercase">
                                                <th>S.No</th>
                                                <th>Family Member's Name</th>
                                                <th>Sex</th>
                                                <th>Age</th>
                                                <th>Relationship's</th>
                                                <th>Ration card/adhaar card, <br /> birth certificate no</th>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $familyRecords = empty($userInfo->family_detail)  ? [] : json_decode($userInfo->family_detail);
                                                $counter = 0;
                                                foreach ($familyRecords as $item) {
                                                    $counter++;
                                                ?>
                                                    <tr>
                                                        <td><?php echo $counter; ?></td>
                                                        <td><input type="text" class="form-control required" value="<?php echo $item->family_name ?>" name="family_name_<?php echo  $counter; ?>" id="family_name_<?php echo  $counter; ?>"></td>
                                                        <td><input type="text" class="form-control required" value="<?php echo $item->sex ?>" name="sex_<?php echo  $counter; ?>" id="sex_<?php echo  $counter; ?>"></td>
                                                        <td><input type="text" class="form-control required" value="<?php echo $item->age ?>" name="age_<?php echo  $counter; ?>" id="age_<?php echo  $counter; ?>"></td>
                                                        <td><input type="text" class="form-control required" value="<?php echo $item->relation ?>" name="relation_<?php echo  $counter; ?>" id="relation_<?php echo  $counter; ?>"></td>
                                                        <td><input type="text" class="form-control required" value="<?php echo $item->adhaar ?>" name="adhaar_<?php echo  $counter; ?>" id="adhaar_<?php echo  $counter; ?>"></td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div><!-- /.box-body -->

                        <div class="box-footer">
                            <input type="submit" id="btnSubmit" class="btn btn-primary" value="Submit" />
                            <input type="reset" class="btn btn-default" value="Reset" />
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-2">
                <?php
                $this->load->helper('form');
                $error = $this->session->flashdata('error');
                if ($error) {
                ?>
                    <div class="alert alert-danger alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php } ?>
                <?php
                $success = $this->session->flashdata('success');
                if ($success) {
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

<script>
    var arr = Array();
    jQuery(document).ready(function(e) {
        $("#addForm").validate({
            submitHandler: function(form) {
                convertRowsToArrays();
                form.submit();
            }
        });

        $("#addUser").submit();
        $(document).find('#family_members').on('change', function(e) {
            var _element = $(this);
            refreshRows(_element.val());
        });
        $(document).find('#familyTable').on('blur', '[name*="adhaar_"]', function(e) {
            convertRowsToArrays();
        });
    });

    function refreshRows(new_count) {
        //how many applications we have drawed now ?
        var old_count = parseInt($('#familyTable tbody tr').length);
        //the difference, we need to add or remove ?
        var rows_difference = parseInt(new_count) - old_count;
        console.log("old count " + old_count);
        console.log("rows differnece " + rows_difference);
        //if we have rows to add
        if (rows_difference > 0) {
            for (var i = 0; i < rows_difference; i++) {
                var sNo = old_count + i;
                addRow((sNo + 1));
            }
            //$('tbody').append() or prepend() new empty rows based on your pattern with a loop
        } else if (rows_difference < 0) //we need to remove rows ..
        {
            convertRowsToArrays();
            var index_start = old_count + rows_difference; //for the LAST X rows

            $('#familyTable tbody tr:gt(' + (index_start - 1) + ')').remove();
        }
    }

    function addRow(index) {
        var markup = "";
        var sNo = index;
        var familyName = '<input type="text" class="form-control required" name="family_name_' + sNo + '" id="family_name_' + sNo + '"/>';
        var sex = '<input type="text" class="form-control required" name="sex_' + sNo + '" id="sex_' + sNo + '"/>';
        var age = '<input type="text" class="form-control required" name="age_' + sNo + '" id="age_' + sNo + '"/>';
        var relation = '<input type="text" class="form-control required" name="relation_' + sNo + '" id="relation_' + sNo + '"/>';
        var adhaar = '<input type="text" class="form-control required" name="adhaar_' + sNo + '" id="adhaar_' + sNo + '"/>';
        var markup = '<tr><td>' + sNo + '</td><td>' + familyName + '</td><td>' + sex + '</td><td>' + age + '</td><td>' + relation + '</td><td>' + adhaar + '</td></tr>';
        $("#familyTable tbody").append(markup);
    }

    function convertRowsToArrays() {
        arr = Array();
        var rows = $('#familyTable').children('tbody').children('tr');
        $(rows).each(function() {
            var familyName = $('[name*="family_name_"]', this).val();
            var sex = $('[name*="sex_"]', this).val();
            var age = $('[name*="age_"]', this).val();
            var relation = $('[name*="relation_"]', this).val();
            var adhaar = $('[name*="adhaar_"]', this).val();
            arr.push({
                "family_name": familyName,
                "sex": sex,
                "age": age,
                "relation": relation,
                "adhaar": adhaar
            });

        });
        $(document).find('input[name="family_detail"]').val(JSON.stringify(arr));
        console.log(JSON.stringify(arr));
    }
</script>