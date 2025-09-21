<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Donors Management
            <small>Add, Edit, Delete</small>
        </h1>
    </section>
    <section class="content">
        <div class="row hidden">
            <div class="col-xs-12 text-right">
                <div class="form-group">
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>donor/create"><i class="fa fa-plus"></i> Add New</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Donors List</h3>
                        <div class="box-tools hidden">
                            <form action="<?php echo base_url() ?>userListing" method="POST" id="searchList">
                                <div class="input-group">
                                    <input type="text" name="searchText" value="<?php echo $searchText; ?>" class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search" />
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
                                <th width="5%">S.No</th>
                                <th width="10%">Name</th>
                                <th width="5%">Phone</th>
                                <th width="5%">Blood Group</th>
                                <th width="5%">Address</th>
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
                                        <td><?php echo $record->donor_name ?>
                                            <br/>
                                            <strong>Weight: </strong> <?php echo $record->weight ?>
                                            <br/>
                                            <strong>Age: </strong> <?php echo $record->age ?>
                                    </td>
                                        <td><?php echo $record->phone_number ?></td>

                                        <td><?php echo $record->blood_group ?></td>
                                        <td><?php echo $record->address ?></td>

                                        <td><?php echo date("d-m-Y", strtotime($record->create_date)) ?></td>
                                        <td class="text-center">
                                            <a class="btn btn-sm btn-danger deleteRecord" href="<?php echo base_url() . 'donor/delete/' ?>" data-recordId="<?php echo $record->id; ?>" title="Delete"><i class="fa fa-trash"></i></a>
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