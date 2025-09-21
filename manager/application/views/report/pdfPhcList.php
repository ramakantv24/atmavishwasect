<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Phc Report 
            <small>Taluka Wise Report</small>
        </h1>
    </section>
    <section class="content">

        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <!-- <div class="box-header">
                    <h3 class="box-title">Phc Report Taluka Wise</h3>
                        <div class="box-tools">
                           
                        </div>
                    </div>/.box-header -->
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover table-border">
                            <tr>
                                <th width="1%">S.No</th>
                                <th width="2%">Profile Image</th>

                                <th width="10%">Member</th>
                                <th width="2%">Age</th>
                                <th width="2%">Expiry Date</th>
                            </tr>
                            <?php
                            if (!empty($userRecords)) { 
                                foreach ($userRecords as $record) {
                            ?>
                          		<?php
                                 /* $path = "images/members/" . $record->image_url;
                                 $type = pathinfo($path, PATHINFO_EXTENSION);
                                 $data = file_get_contents($path); 
                                 $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);*/
                                 $base64 = '';
                                 ?>
                                    <tr>
                                        <td><?php echo $record->id; //echo $counter; ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/members/" . $record->image_url; ?>" target="_blank">
                                                <img style="width: 100px;" src="<?php echo $base64; ?>" alt="">
                                            </a>
                                        </td>
                                        <td class="text-uppercase">
                                            <strong>Name: </strong><?php echo $record->name ?>
                                            <br />
                                            <strong>Card Number: </strong><?php echo $record->card_number ?>
                                            <br />
                                            <strong>Gender: </strong><?php echo $record->gender ?>
                                            <br />
                                            <strong>Family Members: </strong><?php echo $record->family_members ?>
                                            <br />
                                            <strong>Emp Code: </strong><?php echo empty($record->employee_code) ? "not found" : $record->employee_code ?>
                                        </td>


                                        <td><?php echo $record->age ?></td>
                                        <td><?php echo date("d-M-Y", strtotime($record->date_of_expiry)) ?></td>

                                    </tr>
                            <?php
                                }
                            }
                            else{
                                ?>
                                    <tr>
                                        <td colspan="5">
                                            no records found..
                                        </td>
                                    </tr>
                                <?php
                            }
                            ?>
                        </table>

                    </div><!-- /.box-body -->
                   
                </div><!-- /.box -->
            </div>
        </div>
    </section>
</div>

