<style>
    .main-body {
        padding: 15px;
    }

    .card {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, .1), 0 1px 2px 0 rgba(0, 0, 0, .06);
    }

    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 0 solid rgba(0, 0, 0, .125);
        border-radius: .25rem;
    }

    .card-body {
        flex: 1 1 auto;
        min-height: 1px;
        padding: 1rem;
    }

    .gutters-sm {
        margin-right: -8px;
        margin-left: -8px;
    }

    .gutters-sm>.col,
    .gutters-sm>[class*=col-] {
        padding-right: 8px;
        padding-left: 8px;
    }

    .mb-3,
    .my-3 {
        margin-bottom: 1rem !important;
    }

    .bg-gray-300 {
        background-color: #e2e8f0;
    }

    .h-100 {
        height: 100% !important;
    }

    .shadow-none {
        box-shadow: none !important;
    }

    .form-control {
        margin-bottom: 10px;
    }
</style>
<div class="content-wrapper">
    <div class="main-body">


        <div class="row gutters-sm">
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="<?php echo base_url() . "images/members/" . $userInfo->image_url; ?>" alt="" class="rounded-circle" width="150">
                            <div class="mt-3">
                                <h4><?php echo $userInfo->name; ?></h4>
                                <p class="text-secondary mb-1"></p>
                                <p class="text-muted font-size-sm"><?php echo $userInfo->address; ?></p>
                                <button class="btn btn-primary text-uppercase"><?php echo $userInfo->card_number; ?></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mt-3">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <strong>AGE:</strong> <?php echo $userInfo->age ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <strong>PHONE:</strong> <?php echo $userInfo->mobile ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <strong>CARD VALIDATY DATE:</strong> <?php echo date("d-M-Y", strtotime($userInfo->date_of_expiry)) ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <strong>RATION/ADHAAR/BIRTH NO:</strong> <?php echo $userInfo->adhaar_number ?>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <strong>TOTAL FAMILY MEMBERS:</strong> <?php echo $userInfo->family_members ?>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <table class="table table-hover">
                            <tr>
                                <th width="2%">S.No</th>
                                <th width="10%">Name</th>
                                <th width="10%">Image</th>
                                <th width="8%">Cheque No</th>
                                <th width="10%">Cheque Date</th>
                                <th width="8%">Amount</th>
                                <th width="10%">Issue Date</th>
                                <th width="10%">Actions</th> <!-- Added Actions column -->
                            </tr>
                            <?php
                            if (!empty($userRecords)) {
                                foreach ($userRecords as $record) {

                            ?>
                                    <tr>

                                        <td><?php echo  $record->id; ?></td>
                                        <td><?php echo  $record->name; ?></td>
                                        <td>
                                            <a href="<?php echo base_url() . "images/cheques/" . $record->cheque_image_url; ?>" target="_blank">
                                                <img style="width: 100%;" src="<?php echo base_url() . "images/cheques/" . $record->cheque_image_url; ?>" alt="">
                                            </a>
                                        </td>
                                        <td><?php echo  $record->cheque_no; ?></td>
                                        <td><?php echo  date("d-M-Y", strtotime($record->check_date)); ?></td>
                                        <td><?php echo  $record->amount; ?></td>
                                        <td><?php echo  date("d-M-Y", strtotime($record->issue_date)); ?></td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-info edit-btn"
                                                data-id="<?php echo $record->id; ?>"
                                                data-cheque_no="<?php echo htmlspecialchars($record->cheque_no); ?>"
                                                data-cheque_date="<?php echo htmlspecialchars($record->check_date); ?>"
                                                data-amount="<?php echo htmlspecialchars($record->amount); ?>"
                                                data-issue_date="<?php echo htmlspecialchars($record->issue_date); ?>"
                                                data-sub_category="<?php echo htmlspecialchars($record->sub_category); ?>"
                                                title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="<?php echo site_url('accounting/delete/' . $record->id); ?>" class="btn btn-sm btn-danger delete-btn" title="Delete"><i class="fa fa-trash"></i></a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="5">NO RECORDS FOUND</td></tr>';
                            }
                            ?>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 text-right">
                        <div class="form-group">
                            <a class="btn btn-primary" href="<?php echo base_url() ?>accounting/export/excel/<?php echo $userInfo->id ?>" ><i class="fa fa-file-excel-o" aria-hidden="true"></i> Export In Excel</a>
                            <a class="btn btn-primary" href="#" data-toggle="modal" data-target="#myModalGallary"><i class="fa fa-plus"></i> Add Gallary</a>
                            <a class="btn btn-primary" href="#" data-toggle="modal" data-target="#myModal"><i class="fa fa-plus"></i> Add New</a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h4>Gallary</h4>
                    </div>
                    <?php
                    if (!empty($gallery)) {
                        
                        foreach ($gallery as $image) {
                            $imgArr = json_decode($image->images);
                            
                            if (!empty($imgArr)) {
                                foreach ($imgArr as $img) {
                    ?>
                                    <div class="col-md-3">
                                        <div class="thumbnail position-relative">
                                            <a href="<?php echo base_url() . "images/gallery/" . $img; ?>" target="_blank">
                                                <img src="<?php echo base_url() . "images/gallery/" . $img; ?>" alt="Lights" style="width:100%">
                                            </a>
                                            <a href="<?php echo site_url('accounting/delete_gallery_image/' . $image->id . '/' . $img); ?>"
                                                class="btn btn-sm btn-danger delete-gallery-btn"
                                                style="position:absolute;top:5px;right:5px;"
                                                title="Delete Image">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                    <?php }
                            }
                        }
                    } ?>
                </div>

            </div>
        </div>

    </div>
</div>

<div id="myModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="accountingForm" enctype="multipart/form-data" action="<?php echo site_url('accounting/save') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">ACCOUNTING MEMBER</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>Enter cheque related information to generate payment for member.</p>
                    <input type="hidden" name="member_id" value="<?php echo $userInfo->id ?>">
                    <input type="hidden" name="card_number" value="<?php echo $cardNumber ?>">

                    <label for="mmname">Name</label>
                    <input type="text" class="form-control required" value="" id="mmname" name="name" maxlength="128">

                    <label for="cheque_no">Cheque No</label>
                    <input type="text" class="form-control required" value="" id="cheque_no" name="cheque_no" maxlength="128">

                    <label for="cheque_date">Cheque Date</label>
                    <input autocomplete="off" placeholder="select date" data-date-format='yyyy-mm-dd' name="chequeDate" id="chequeDate" type="text" class="form-control datepicker" value="">

                    <label for="cheque_image">Cheque Image</label>
                    <input type="file" class="form-control required" id="cheque_image" name="cheque_image" discount="20">


                    <label for="amount">Amount</label>
                    <input type="text" class="form-control required" value="" id="amount" name="amount" maxlength="128">

                    <label for="cheque_date">Issue Date</label>
                    <input autocomplete="off" placeholder="select date" data-date-format='yyyy-mm-dd' name="chequeIssueDate" id="chequeIssueDate" type="text" class="form-control datepicker" value="">

                    <label for="sub_category">Sub category</label>
                    <select name="sub_category" id="sub_category" class="form-control">
                        <option value="">-Select-</option>
                        <?php
                        $arr = getSubCategoryList();
                        foreach ($arr as $item) {
                            echo '<option value="' . $item . '">' . $item . '</option>';
                        }
                        ?>
                    </select>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnRenewSubmit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Edit Modal -->
<div id="editModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editAccountingForm" enctype="multipart/form-data" action="<?php echo site_url('accounting/update') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Cheque Details</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">

                    <label for="edit_name">Name</label>
                    <input type="text" class="form-control required" id="edit_name" name="name" maxlength="128">

                    <label for="edit_cheque_no">Cheque No</label>
                    <input type="text" class="form-control" id="edit_cheque_no" name="cheque_no" maxlength="128">

                    <label for="edit_cheque_date">Cheque Date</label>
                    <input autocomplete="off" placeholder="select date" data-date-format='yyyy-mm-dd' name="chequeDate" id="edit_cheque_date" type="text" class="form-control datepicker">

                    <label for="cheque_image">Cheque Image</label>
                    <input type="file" class="form-control required" id="cheque_image" name="cheque_image" discount="20">

                    <label for="edit_amount">Amount</label>
                    <input type="text" class="form-control" id="edit_amount" name="amount" maxlength="128">

                    <label for="edit_issue_date">Issue Date</label>
                    <input autocomplete="off" placeholder="select date" data-date-format='yyyy-mm-dd' name="chequeIssueDate" id="edit_issue_date" type="text" class="form-control datepicker">

                    <label for="edit_sub_category">Sub category</label>
                    <select name="sub_category" id="edit_sub_category" class="form-control">
                        <option value="">-Select-</option>
                        <?php
                        $arr = getSubCategoryList();
                        foreach ($arr as $item) {
                            echo '<option value="' . $item . '">' . $item . '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div id="myModalGallary" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="accountingForm2" enctype="multipart/form-data" action="<?php echo site_url('accounting/savegallary') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Add Gallary</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p>Add Multiple Member Images</p>

                    <input type="hidden" name="member_id" value="<?php echo $userInfo->id ?>">
                    <input type="hidden" name="card_number" value="<?php echo $cardNumber ?>">

                    <label for="cheque_image">Images</label>
                    <input type="file" class="form-control required" id="cheque_image1" name="gallary_image1" discount="20">
                    <input type="file" class="form-control required" id="cheque_image2" name="gallary_image2" discount="20">
                    <input type="file" class="form-control required" id="cheque_image3" name="gallary_image3" discount="20">
                    <input type="file" class="form-control required" id="cheque_image4" name="gallary_image4" discount="20">
                    <input type="file" class="form-control required" id="cheque_image5" name="gallary_image5" discount="20">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnRenewSubmit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    jQuery(document).ready(function(e) {
        $('#accountingForm').on('submit', (function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: $(this).attr('method'),
                url: $(this).attr('action'),
                data: formData,
                enctype: 'multipart/form-data',
                processData: false, // Important!
                contentType: false, // Important!
                cache: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        alert("record is saved.");
                        window.location.reload();
                    } else {
                        alert("Error save record.");
                    }
                },
                error: function(data) {}
            });
        }));
    });

    jQuery(document).ready(function(e) {
        $('#accountingForm2').on('submit', (function(e) {
            e.preventDefault();
            var formData = new FormData(this);

            $.ajax({
                type: $(this).attr('method'),
                url: $(this).attr('action'),
                data: formData,
                enctype: 'multipart/form-data',
                processData: false, // Important!
                contentType: false, // Important!
                cache: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        alert("record is saved.");
                        window.location.reload();
                    } else {
                        alert("Error save record.");
                    }
                },
                error: function(data) {}
            });
        }));
    });
</script>

<script>
    $(document).on('click', '.edit-btn', function(e) {
        e.preventDefault();
        $('#edit_name').val($(this).data('name'));
        $('#edit_id').val($(this).data('id'));
        $('#edit_cheque_no').val($(this).data('cheque_no'));
        $('#edit_cheque_date').val($(this).data('cheque_date'));
        $('#edit_amount').val($(this).data('amount'));
        $('#edit_issue_date').val($(this).data('issue_date'));
        $('#edit_sub_category').val($(this).data('sub_category'));
        $('#editModal').modal('show');
    });
    $('#editAccountingForm').on('submit', function(e) {
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            type: $(this).attr('method'),
            url: $(this).attr('action'),
            data: formData,
            enctype: 'multipart/form-data',
            processData: false, // Important!
            contentType: false, // Important!
            cache: false,
            dataType: 'json',
            success: function(res) {
                if (res.status) {
                    alert("Record updated successfully.");
                    $('#editModal').modal('hide');
                    window.location.reload();
                } else {
                    alert("Error updating record.");
                }
            },
            error: function(data) {
                alert("An error occurred while updating the record.");
            }
        });
    });
    //click on delete button
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        if (confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                type: 'get',
                url: url,
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        alert("Record deleted successfully.");
                        window.location.reload();
                    } else {
                        alert("Error deleting record.");
                    }
                },
                error: function(data) {
                    alert("An error occurred while deleting the record.");
                }
            });
        }
    });

    $(document).on('click', '.delete-gallery-btn', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        if (confirm('Are you sure you want to delete this image?')) {
            $.ajax({
                type: 'get',
                url: url,
                dataType: 'json',
                success: function(res) {
                    if (res.status) {
                        alert('Image deleted successfully.');
                        window.location.reload();
                    } else {
                        alert('Error deleting image.');
                    }
                },
                error: function() {
                    alert('An error occurred while deleting the image.');
                }
            });
        }
    });
</script>