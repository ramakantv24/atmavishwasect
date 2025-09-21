<style>
    .form-flex {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .drop {
        margin-top: 12px;
    }

    form .searchList {
        padding: 7px 11px;
    }

.w-50 {
    width: 40%;
}
.top {
    margin-top: 28px;
}
</style>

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
                <div class="row" style="margin-bottom: 5px;">

                    
                    <div class="col-md-8">
                        <form action="<?php echo base_url() ?>report/phc" method="POST" id="searchList" class="form-flex">
                          	<div class="form-group w-50">
                              <label for="name">EMP CODE</label>
                              <?php $emp_code = $emp_code ? $emp_code : ''; ?>
                              <input type="text" class="form-control" value="<?php echo $emp_code; ?>" name="emp_code" >
                          </div>
                            <div class="input-group drop w-50">
                                <select name="searchText" id="searchText" class="form-control pull-right" >

                                    <option value="" class="text-uppercase">
                                        --- SELECT TALUKA ---
                                    </option>
                                    <?php
                                    $arr = getTalukaList();

                                    foreach ($arr as $item) {
                                        $cssClass = stristr($searchText, $item) ? 'selected' : '';
                                        echo '<option ' . $cssClass . ' value="' . $item . '">' . $item . '</option>';
                                    }
                                    ?>

                                </select>
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-default searchList"><i class="fa fa-search"></i></button>
                                </div>

                            </div>

                        </form>
                    </div>

                    <div class="col-md-2 top">
                        <form class="form" action="<?php echo base_url() ?>report/export/phc" method="POST">
                            <div class="input-group">
                                <input type="hidden" name="searchText" value="<?php echo $searchText; ?>" />
							    <input type="hidden" name="emp_code" value="<?php echo $emp_code; ?>" />
							    <input type="hidden" name="segment" value="<?php echo $segment;?>">
                                <div class="input-group-btn">
                                    <button class="btn btn-danger btn-block">
                                       DOWNLOAD PDF
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                    <div class="col-md-2 top">
                        <form class="form" action="<?php echo base_url() ?>report/excel/phc" method="POST">
                            <input type="hidden" name="searchText" value="<?php echo $searchText; ?>" />
							<input type="hidden" name="emp_code" value="<?php echo $emp_code; ?>" />
							<input type="hidden" name="segment" value="<?php echo $segment;?>">
                            <div class="input-group">
                                <div class="input-group-btn">
                                    <button class="btn btn-danger btn-block">
                                       Export In Excel
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Phc Report Taluka Wise</h3>
                        <div class="box-tools">


                        </div>
                    </div><!-- /.box-header -->
                    <div class="box-body table-responsive no-padding">
                        <table class="table table-hover">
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
                                    $counter++;
                            ?>
                                    <tr>
                                        <td><?php echo $record->id; //echo $counter; 
                                            ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/members/" . $record->image_url; ?>" target="_blank">
                                                <img style="width: 100px;" src="<?php echo base_url() . "images/members/" . $record->image_url; ?>" alt="">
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
                            } else {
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
    jQuery(document).ready(function() {
        jQuery('ul.pagination li a').click(function(e) {
            e.preventDefault();
            var link = jQuery(this).get(0).href;
            var value = link.substring(link.lastIndexOf('/') + 1);
            jQuery("#searchList").attr("action", baseURL + "report/phc/" + value);
            jQuery("#searchList").submit();
        });
    });
</script>