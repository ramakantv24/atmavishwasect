<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <i class="fa fa-users"></i> Gallery Management
      <small>Add, View Delete</small>
    </h1>
  </section>
  <section class="content">
    <div class="row">
      <div class="col-xs-12 text-right">
        <div class="form-group">
          <a class="btn btn-primary" href="<?php echo base_url(); ?>gallery/create"><i class="fa fa-plus"></i> Add New</a>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-xs-12">
        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Gallery List</h3>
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
                <th width="1%">S.No</th>
                <th width="10%">Name</th>
                <th width="10%">Event</th>
                <th width="10%">Images</th>
                <th width="2%">Create Date</th>
                <th width="5%" class="text-center">Actions</th>
              </tr>

              <?php
              if (!empty($gallaryRecords)) {
                foreach ($gallaryRecords as $record) {
                  $counter++;
              ?>
                  <tr>
                    <td><?php echo $counter; ?></td>
                    <td class="text-uppercase">
                      <?php echo $record->name ?>
                    </td>
                    <td class="text-uppercase">
                      <?php echo $record->event ?>
                    </td>
                    <td
                      <a href="<?php echo base_url() . "uploads/gallery/" . $record->image; ?>" target="_blank">
                      <img style="width: 80px;height:80px;" src="<?php echo base_url() . "uploads/gallery/" . $record->image; ?>" alt="">
                      </a>
                    </td>
                    <td><?php echo date("d-M-Y", strtotime($record->create_date)) ?></td>
                    <td class="text-center">
                      <a class="btn btn-sm btn-info" href="<?php echo base_url() . 'gallery/view/' . $record->id; ?>" title="View"><i class="fa fa-eye"></i></a>
                      <a class="btn btn-sm btn-danger" href="<?php echo base_url() . 'gallery/delete/' ?><?php echo $record->id; ?>" title="Delete" onclick="return confirm('Are you sure you want to delete?');"><i class="fa fa-trash"></i></a>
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