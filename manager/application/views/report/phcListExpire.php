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
                    <div class="box-header">
                        <h3 class="box-title">Phc Expired Member Report Taluka Wise </h3>
                        <div class="box-tools">
                            <form action="<?php echo base_url() ?>report/phcExpire" class="form-inline" method="POST" id="searchList">
                                <div class="input-group">
                                    <!-- <label for="startDate">Select Date</label> -->
                                    <div class="input-group date">
                                        <input autocomplete="off" placeholder="select expire date" data-date-format='yyyy-mm-dd' name="startDate" id="startDate" type="text" class="form-control datepicker" value="<?php echo set_value('startDate', $startDate); ?>">
                                        <div class="input-group-addon">
                                            <span class="glyphicon glyphicon-th"></span>
                                        </div>
                                    </div>
                                    <div class="input-group">

                                        <select name="searchText" id="searchText" class="form-control pull-right" style="width: 170px;">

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
                                </div>
                            </form>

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
                                        <td><?php echo date("d-M-Y", strtotime($record->date_of_expiry)) ?>
                                            <?php
                                            $isExpired = date("Y/m/d", strtotime($record->date_of_expiry)) <=  date('Y/m/d') ? true : false;
                                            if ($isExpired) {
                                                echo '<button data-member-id="'.$record->id.'" class="renewButton btn btn-sm btn-info btn-block" type="button" style="margin-top: 4px; font-size: 16px;">RENEW</button>';
                                            }
                                            ?>

                                        </td>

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
        <div id="myModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                   <form id="renewForm" action="<?php echo site_url('phc/renewMember') ?>" method="post">
                   <div class="modal-header">
                        <h5 class="modal-title">RENEW MEMBER</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>Select date to renew the selected member!</p>
                        <input type="hidden" name="member_id">
                        <div class="input-group date">
                            <input autocomplete="off" placeholder="select date" data-date-format='yyyy-mm-dd' name="renewDate" id="renewDate" type="text" class="form-control datepicker" value="<?php echo set_value('renewDate', $startDate); ?>">
                            <div class="input-group-addon">
                                <span class="glyphicon glyphicon-th"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" id="btnRenewSubmit" class="btn btn-primary">Save changes</button>
                    </div>
                   </form>
                </div>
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
            jQuery("#searchList").attr("action", baseURL + "report/phcExpire/" + value);
            jQuery("#searchList").submit();
        });
        $(".renewButton").click(function () {
            var _self = $(this);
            $('input[name=member_id]').val(_self.attr('data-member-id'));
            $("#myModal").modal("show");
        });

        $('#renewForm').on('submit', function(e){
            e.preventDefault();
            console.log($(this).serialize());
            jQuery.ajax({
                url: $(this).attr('action'),
                type: 'post',
                //dataType : "json",
                data: $(this).serialize(),
                success: function(response){
                    // if(data.response = true) { 
                           
                    //  }
                    alert("User is successfully renwed.");
                    $('#searchList').submit();
                }
            });
        });
    });
</script>