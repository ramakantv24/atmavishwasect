<?php error_reporting(0) ?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Phc Management
            <small>Add, Edit, Delete</small>
        </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-xs-12 text-right">
                <div class="form-group">
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>phc/create"><i class="fa fa-plus"></i> Add New</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Phc Members List</h3>
                        <div class="box-tools">
                            <form action="<?php echo base_url() ?>phc/list" method="POST" id="searchList">
                                <div class="input-group">
                                <input type="text" name="citySearchText" value="<?php echo $citySearchText; ?>" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Enter city to search.." />

                                    <input type="text" name="searchText" value="<?php echo $searchText; ?>" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search Card No.." />
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-default searchList"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div><!-- /.box-header -->
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover">
                            <tr>
                                <th width="1%">S.No</th>
                                <th width="5%">Profile Image</th>
                                <th width="10%">Member</th>
                                <th width="2%">Age</th>
                                <th width="5%">Qr Code</th>
                                <th width="2%">Expiry Date</th>
                                <th width="2%">Payment Status</th>
                                <th width="2%">Delevery date</th>
                                <th width="5%" class="text-center">Actions</th>
                            </tr>
                            <?php
                            if (!empty($userRecords)) {
                                foreach ($userRecords as $record) {
                                    $counter++;
                            ?>
                                    <tr>
                                        <td><?php echo $record->id; //echo $counter; ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/members/" . $record->image_url; ?>" target="_blank">
                                                <img style="width: 100%;" src="<?php echo base_url() . "images/members/" . $record->image_url; ?>" alt="">
                                            </a>
                                        </td>
                                        <td class="text-uppercase">
                                            <strong>Name: </strong><?php echo $record->name ?>
                                            <br/>
                                                <strong>Card Number: </strong><?php echo $record->card_number ?>
                                                <br/>
                                            <strong>Gender: </strong><?php echo $record->gender ?>
                                            <br/>
                                            <strong>Family Members: </strong><?php echo $record->family_members ?>
                                            <br/>
                                            <strong>Emp Code: </strong><?php echo empty($record->employee_code ) ? "not found" : $record->employee_code ?>
                                        </td>
                                        <td><?php echo $record->age ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/barcode/" . $record->barcode_image; ?>" target="_blank">
                                                <img style="width: 100%;" src="<?php echo base_url() . "images/barcode/" . $record->barcode_image; ?>" alt="">
                                            </a>
                                        </td>
                                        <td><?php echo date("d-M-Y", strtotime($record->date_of_expiry)) ?></td>
                                        <td><?php echo $record->payment_status; ?></td>
                                        <td><?php if (isset($record->delevery_date) && $record->delevery_date) { echo date("d-M-Y", strtotime($record->delevery_date)); }  ?></td>
                                        <td class="text-center">                                           
                                            <a class="btn btn-sm btn-info" href="<?php echo base_url() . 'phc/edit/' . $record->id; ?>" title="Edit"><i class="fa fa-pencil"></i></a>
                                            <a class="btn btn-sm btn-danger deleteRecord" href="<?php echo base_url() . 'phc/delete/' ?>" data-recordId="<?php echo $record->id; ?>" title="Delete"><i class="fa fa-trash"></i></a>
                                           <a class="btn btn-sm btn-primary" href="<?php echo base_url() . 'phc/view_pdf/' . $record->id; ?>" title="Print PDF" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </table>
                    </div><!-- /.box-body -->
                    <div class="box-footer clearfix">
                        <?php echo $this->pagination->create_links(); ?>
                    </div>
                </div><!-- /.box -->
            </div>
        </div>
    </section>
</div>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/common.js" charset="utf-8"></script>