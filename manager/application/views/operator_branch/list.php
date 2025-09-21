<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Operator Management
            <small>Add, Edit, Delete</small>
        </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-xs-12 text-right">
                <div class="form-group">
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>branch-operator/create"><i class="fa fa-plus"></i> Add New</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Operator List</h3>
                        <div class="box-tools">
                            <form action="<?php echo base_url() ?>branch-operator/list" method="POST" id="searchList">
                                <div class="input-group">
                                    <input type="text" name="searchText" value="<?php echo $searchText; ?>" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search Operator Code.." />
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
                                <th width="2%">S.No</th>
                                <th width="5%">Profile Image</th>
                                <th width="10%">Information</th>
                                <th width="5%">Designation</th>
                                <th width="5%">Branch</th>
                                <th width="5%">Blood Group</th>
                                <th width="5%">Mobile</th>
                                <th width="5%">Qr Code</th>
                                <th width="5%">Status</th>
                                <th width="5%">Create Date</th>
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
                                            <a href="<?php echo base_url() . "images/employee/" . $record->employee_image_url; ?>" target="_blank">
                                                <img style="width: 100%;" src="<?php echo base_url() . "images/employee/" . $record->employee_image_url; ?>" alt="">
                                            </a>
                                        </td>
                                        <td>
                                            <p>
                                                <strong>Name: </strong> <?php echo $record->name ?>
                                            </p>
                                            <p>
                                                <strong>Address: </strong> <?php echo empty($record->address) ? "not found" : $record->address; ?> 
                                            </p>
                                            <strong>Operator Code: </strong> <?php echo $record->employee_code ?>
                                        </td>
                                        <td><?php echo $record->designation ?></td>
                                        <td><?php echo $record->branch_name ?></td>

                                        <td><?php echo $record->blood_group ?></td>
                                        <td><?php echo $record->mobile ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/barcode/" . $record->barcode_image; ?>" target="_blank">
                                                <img style="width: 100%;" src="<?php echo base_url() . "images/barcode/" . $record->barcode_image; ?>" alt="">
                                            </a>
                                        </td>
                                        <td><?php echo $record->is_active > 0 ?'<em class="text-success">working</em>':'<em class="text-warning">non working</em>'; ?></td>
                                        <td><?php echo date("d-m-Y", strtotime($record->create_date)) ?></td>

                                        <td class="text-center">
                                            <a class="btn btn-sm btn-info" href="<?php echo base_url() . 'branch-operator/edit/' . $record->id; ?>" title="Edit"><i class="fa fa-pencil"></i></a>
                                            <a class="btn btn-sm btn-danger deleteRecord" href="<?php echo base_url() . 'branch-operator/delete/' ?>" data-recordId="<?php echo $record->id; ?>" title="Delete"><i class="fa fa-trash"></i></a>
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