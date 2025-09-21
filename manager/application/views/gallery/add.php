<style>
    table th {
        font-size: 11px;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Gallery Management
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
                        <h3 class="box-title">Enter GalleryDetails</h3>
                    </div><!-- /.box-header -->
                    <!-- form start -->
                    <?php $this->load->helper("form"); ?>
                    <form role="form" id="addForm" enctype='multipart/form-data' action="<?php echo base_url() ?>gallery/postGalleryRequest" method="post" role="form">
                        <div class="box-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title">Name</label>
                                        <input type="text" class="form-control required" id="name" name="name" placeholder="Enter Name">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="event">Events</label>
                                        <!-- <select name="event" id="event" class="form-control">
                                            <option value="">-Select-</option>
                                            <option value="Environment Awareness Programs">Environment Awareness Programs</option>
                                            <option value="Blood Donate Camps">Blood Donate Camps</option>
                                            <option value="Cultural Programs">Cultural Programs</option>
                                            <option value="Health Awareness Programs">Health Awareness Programs</option>
                                            <option value="Cleaness Awareness Programs">Cleaness Awareness Programs</option>
                                        </select> -->
                                        <input type="text" class="form-control required" id="event" name="event" placeholder="Enter Name">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name">Images (please select multiple image)</label>
                                        <input type="file" class="form-control required" id="image" name="image[]" multiple>                                        
                                    </div>
                                </div>

                            </div>
                            <div class="row">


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