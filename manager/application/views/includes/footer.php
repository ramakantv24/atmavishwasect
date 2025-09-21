<footer class="main-footer">
  <div class="pull-right hidden-xs">
    <b>Metron Solutions</b> Admin System | Version 1.5
  </div>
  <strong>Copyright &copy; 2019-2020 <a href="https://metronsolution.com/" target="_blank">Metron</a>.</strong> All rights reserved.
</footer>
<div id="accountingModal" class="modal fade" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="renewForm" action="<?php echo site_url('accounting/member') ?>" method="get">
        <div class="modal-header">
          <h5 class="modal-title">ENTER CARD NUMBER <button type="button" class="close" data-dismiss="modal">&times;</button></h5>

        </div>
        <div class="modal-body">
          <p>Enter card number to search member for accounting purposes!</p>
          <div class="form-group">
            <input type="text" class="form-control required" id="card_number" name="card_number" maxlength="128">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js" type="text/javascript"></script>
<!-- <script src="<?php echo base_url(); ?>assets/dist/js/pages/dashboard.js" type="text/javascript"></script> -->
<script src="<?php echo base_url(); ?>assets/js/jquery.validate.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/js/validation.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/plugins/datepicker/js/bootstrap-datepicker.min.js" type="text/javascript">
</script>
<script type="text/javascript">
  var windowURL = window.location.href;
  pageURL = windowURL.substring(0, windowURL.lastIndexOf('/'));
  var x = $('a[href="' + pageURL + '"]');
  x.addClass('active');
  x.parent().addClass('active');
  var y = $('a[href="' + windowURL + '"]');
  y.addClass('active');
  y.parent().addClass('active');

  $("input.datepicker").datepicker({
    orientation: "bottom",
    todayBtn: "linked",
    format: 'yyyy-mm-dd'
  });
</script>
</body>

</html>