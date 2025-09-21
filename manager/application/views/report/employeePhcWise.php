<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-users"></i> Employee PHC Registration Report 
            <small>Employee Wise Phc Report</small>
        </h1>
    </section>
    <section class="content">
    <div class="row">
            <form action="<?php echo base_url() ?>report/employee" id="searchList" method="POST">
                <div class="col-sm-2">
                    <div class="form-group">
                        <label for="startDate">Starte Date</label>
                        <div class="input-group date">
                            <input autocomplete="off" data-date-format='yyyy-mm-dd' name="startDate" id="startDate"
                                type="text" class="form-control datepicker"
                                value="<?php echo set_value('startDate', $startDate); ?>">
                            <div class="input-group-addon">
                                <span class="glyphicon glyphicon-th"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label for="endDate">End Date</label>
                        <div class="input-group date">
                            <input autocomplete="off" data-date-format='yyyy-mm-dd' name="endDate" id="endDate"
                                type="text" class="form-control datepicker"
                                value="<?php echo set_value('endDate', $endDate); ?>">
                            <div class="input-group-addon">
                                <span class="glyphicon glyphicon-th"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-1">
                    <div class="form-group">
                        <label for="endDate">&nbsp;</label>
                        <div class="input-group date">
                            <input type="submit" value="search" id="btSubmit" class="btn btn-info btn-block" />
                        </div>
                    </div>
                </div>
               

            </form>

        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                    <h3 class="box-title">Employee PHC Registration Report </h3>
                        <div class="box-tools">
                        
                        </div>
                    </div><!-- /.box-header -->
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover">
                            <tr>
                                <th width="1%">S.No</th>
                                <th width="2%">Profile Image</th>
                                <th width="10%">Employee Info</th>
                                <th width="2%">Create Date</th>
                            </tr>
                            <?php
                            if (!empty($userRecords)) {
                                foreach ($userRecords as $record) {
                                    $counter++;
                            ?>
                                    <tr>
                                        <td><?php echo $counter; ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/employee/" . $record['employee_image_url']; ?>" target="_blank">
                                                <img style="width: 100px;" src="<?php echo base_url() . "images/employee/" . $record['employee_image_url']; ?>" alt="">
                                            </a>
                                        </td>
                                        <td class="text-uppercase">
                                            <strong>Name: </strong><?php echo $record['name'] ?>
                                            <br />
                                            <strong>Emp Code: </strong><?php echo empty($record['employee_code']) ? "not found" : $record['employee_code'] ?>
                                        </td>
                                        <td><?php echo date("d-M-Y", strtotime($record['create_date'])) ?></td>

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
                    <div class="box-footer clearfix">
                        <?php echo $this->pagination->create_links(); ?>
                    </div>
                </div><!-- /.box -->
            </div>
        </div>
    </section>
</div>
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
