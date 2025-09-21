<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Tieup Management
            <small>Add, Edit, Delete</small>
        </h1>
    </section>
    <section class="content">
        <div class="row">
            <div class="col-xs-12 text-right">
                <div class="form-group">
                    <a class="btn btn-primary" href="<?php echo base_url(); ?>coordinator/create"><i class="fa fa-plus"></i> Add New</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Tieup List</h3>
                        <div class="box-tools">
                            <form action="<?php echo base_url() ?>coordinator/list/" method="POST" id="searchList">
                                <div class="input-group">
                                    <!-- <input type="text" name="searchText" value="<?php echo $searchText; ?>" 
                                    class="form-control input-sm pull-right" style="width: 150px;" placeholder="Search" /> -->
                                    <select name="searchText" id="searchText" style="width: 200px;" class="form-control input-sm pull-right">
                                        <?php 
                                            echo '<option value="">------ Select Category -------</option>';
                                            foreach($categories as $category){
                                                $selected = $searchText == $category->name ? "selected" : '';
                                                echo '<option '.$selected.' value="'.$category->name.'">'.$category->name.'</option>';
                                            }   
                                        ?>
                                    </select>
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
                                <th width="5%">Image</th>
                                <th width="20%">Name</th>
                                <th width="20%">Category</th>
                                <th width="10%">Location</th>
                                <th width="10%">Mobile</th>
                                <th width="10%">Discount (%)</th>
                                <th>Create Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                            <?php
                            if (!empty($userRecords)) {
                                foreach ($userRecords as $record) {
                                    $counter++;
                            ?>
                                    <tr>
                                    <td><?php echo $record->id; //echo $counter; ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/offices/" . $record->image_url; ?>" target="_blank">
                                                <img style="width: 80px;" src="<?php echo base_url() . "images/offices/" . $record->image_url; ?>" alt="">
                                            </a>
                                        </td>
                                        <td><?php echo $record->name ?></td>
                                        <td><?php echo $record->category ?></td>
                                        <td><?php echo $record->location ?></td>
                                        <td><?php echo $record->mobile ?></td>
                                        <td><?php echo $record->discount_from .' to '.$record->discount.'%' ?></td>
                                        <td><?php echo date("d-m-Y", strtotime($record->create_date)) ?></td>
                                        <td class="text-center">
                                            <a class="btn btn-sm btn-info" href="<?php echo base_url() . 'coordinator/edit/' . $record->id; ?>" title="Edit"><i class="fa fa-pencil"></i></a>
                                            <a class="btn btn-sm btn-danger deleteRecord" href="<?php echo base_url() . 'coordinator/delete/' ?>" data-recordId="<?php echo $record->id; ?>" title="Delete"><i class="fa fa-trash"></i></a>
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
<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery('ul.pagination li a').click(function (e) {
           
            e.preventDefault();            
            var link = jQuery(this).get(0).href;            
            var value = link.substring(link.lastIndexOf('/') + 1);
            jQuery("#searchList").attr("action", link);
            jQuery("#searchList").submit();
        });
    });
</script>