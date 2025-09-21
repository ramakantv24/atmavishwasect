<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo $pageTitle; ?></title>
  <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
  <!-- Bootstrap 3.3.4 -->
  <link href="<?php echo base_url(); ?>assets/bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <!-- FontAwesome 4.3.0 -->
  <link href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
  <!-- Ionicons 2.0.0 -->
  <link href="<?php echo base_url(); ?>assets/bower_components/Ionicons/css/ionicons.min.css" rel="stylesheet" type="text/css" />
  <!-- Theme style -->
  <link href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
  <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
  <link href="<?php echo base_url(); ?>assets/dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
  <style>
    .error {
      color: red;
      font-weight: normal;
    }
  </style>
  <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
  <script type="text/javascript">
    var baseURL = "<?php echo base_url(); ?>";
  </script>

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <header class="main-header">
      <!-- Logo -->
      <a href="<?php echo base_url(); ?>" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>MI</b>L</span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>Admin System</b></span>
      </a>
      <!-- Header Navbar: style can be found in header.less -->
      <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <li class="dropdown tasks-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                <i class="fa fa-history"></i>
              </a>
              <ul class="dropdown-menu">
                <li class="header"> Last Login : <i class="fa fa-clock-o"></i> <?= empty($last_login) ? "First Time Login" : $last_login; ?></li>
              </ul>
            </li>
            <!-- User Account: style can be found in dropdown.less -->
            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <img src="<?php echo base_url(); ?>assets/dist/img/avatar.png" class="user-image" alt="User Image" />
                <span class="hidden-xs"><?php echo $name; ?></span>
              </a>
              <ul class="dropdown-menu">
                <!-- User image -->
                <li class="user-header">

                  <img src="<?php echo base_url(); ?>assets/dist/img/avatar.png" class="img-circle" alt="User Image" />
                  <p>
                    <?php echo $name; ?>
                    <small><?php echo $role_text; ?></small>
                  </p>

                </li>
                <!-- Menu Footer-->
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="<?php echo base_url(); ?>profile" class="btn btn-warning btn-flat"><i class="fa fa-user-circle"></i> Profile</a>
                  </div>
                  <div class="pull-right">
                    <a href="<?php echo base_url(); ?>logout" class="btn btn-default btn-flat"><i class="fa fa-sign-out"></i> Sign out</a>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
    </header>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu" data-widget="tree">
          <li class="header">MAIN NAVIGATION</li>
          <li>
            <a href="<?php echo base_url(); ?>dashboard">
              <i class="fa fa-dashboard"></i> <span>Dashboard</span></i>
            </a>
          </li>

          <?php
          if ($role == ROLE_ADMIN) {
          ?>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-file"></i> <span>MANAGEMENT MASTER</span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu">
                <li class="<?php echo activate_menu('category/list'); ?>">
                  <a href="<?php echo base_url(); ?>category/list">
                    <i class="fa fa-building"></i>
                    <span>Categories</span>
                  </a>
                </li>
                <li class="<?php echo activate_menu('coordinator/list'); ?>">
                  <a href="<?php echo base_url(); ?>coordinator/list">
                    <i class="fa fa-building"></i>
                    <span>Tie-ups</span>
                  </a>
                </li>

                <li class="<?php echo activate_menu('phc/list'); ?>">
                  <a href="<?php echo base_url(); ?>phc/list">
                    <i class="fa fa-users"></i>
                    <span>Phc Yojna Members</span>
                  </a>
                </li>

                <li class="<?php echo activate_menu('donor/list'); ?>">
                  <a href="<?php echo base_url(); ?>donor/list">
                    <i class="fa fa-tint"></i>
                    <span>Blood Donors</span>
                  </a>
                </li>

                <li class="<?php echo activate_menu('employee/list'); ?>">
                  <a href="<?php echo base_url(); ?>employee/list">
                    <i class="fa fa-user"></i>
                    <span>Employees</span>
                  </a>
                </li>
				
				 <li class="<?php echo activate_menu('operator/list'); ?>">
                  <a href="<?php echo base_url(); ?>operator/list">
                    <i class="fa fa-user"></i>
                    <span>Operator</span>
                  </a>
                </li>

              </ul>
            </li>
            <li class="treeview">
              <a href="#" data-toggle="modal" data-target="#accountingModal">
                <i class="fa fa-balance-scale"></i> <span>ACCOUNTING</span>
              </a>
            <li>
            <li class="treeview">
              <a href="#">
                <i class="fa fa-files-o"></i> <span>REPORTS MASTER</span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu">
                <li class="<?php echo activate_menu('report/phc'); ?>">
                  <a href="<?php echo base_url(); ?>report/phc">
                    <i class="fa fa-file"></i>
                    <span>PHC</span>
                  </a>
                </li>
                <li class="<?php echo activate_menu('report/phcExpire'); ?>">
                  <a href="<?php echo base_url(); ?>report/phcExpire">
                    <i class="fa fa-calendar-times-o"></i>
                    <span>PHC Expired</span>
                  </a>
                </li>

                <li class="<?php echo activate_menu('report/employee'); ?>">
                  <a href="<?php echo base_url(); ?>report/employee">
                    <i class="fa fa-users"></i>
                    <span>Phc Registrations</span>
                  </a>
                </li>


              </ul>
            </li>
			
			<li class="treeview">
              <a href="#">
                <i class="fa fa-files-o"></i> <span>BRANCH</span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu">
                <li class="<?php echo activate_menu('branch/add'); ?>">
                  <a href="<?php echo base_url(); ?>branch/add">
                    <i class="fa fa-file"></i>
                    <span>Add Branch</span>
                  </a>
                </li>
                <li class="<?php echo activate_menu('branch/list'); ?>">
                  <a href="<?php echo base_url(); ?>branch/list">
                    <i class="fa fa-calendar-times-o"></i>
                    <span>All Branch</span>
                  </a>
                </li>

              </ul>
            </li>

            <li class="treeview1">
              <a href="<?php echo base_url(); ?>gallery/list">
                <i class="fa fa-files-o"></i> <span>Gallery</span>
              </a>
            </li>
			
			<!--<li class="treeview-update">
              <a href="<?php echo base_url(); ?>employee/update"">
                <i class="fa fa-files-o"></i> <span>Employee Update</span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
            </li>-->
			
          <?php
          }elseif($role==ROLE_EMPLOYEE){
          ?>
			<li class="<?php echo activate_menu('employee-phc/list'); ?>">
			  <a href="<?php echo base_url(); ?>employee-phc/list">
				<i class="fa fa-users"></i>
				<span>Phc Yojna Members</span>
			  </a>
			</li>
		  <?php
            }elseif($role==ROLE_OPERATOR){
          ?>
		     <li class="<?php echo activate_menu('operator-phc/list'); ?>">
			  <a href="<?php echo base_url(); ?>operator-phc/list">
				<i class="fa fa-users"></i>
				<span>Phc Yojna Members</span>
			  </a>
			</li>
		  <?php }elseif($role==ROLE_BRANCH){ ?>
		  
		      <li class="<?php echo activate_menu('branch-phc/list'); ?>">
				  <a href="<?php echo base_url(); ?>branch-phc/list">
					<i class="fa fa-users"></i>
					<span>Phc Yojna Members</span>
				  </a>
			  </li>
			  <li class="<?php echo activate_menu('branch-employee/list'); ?>">
				  <a href="<?php echo base_url(); ?>branch-employee/list">
					<i class="fa fa-users"></i>
					<span>Employees</span>
				  </a>
			  </li>
			  <li class="<?php echo activate_menu('branch-operator/list'); ?>">
				  <a href="<?php echo base_url(); ?>branch-operator/list">
					<i class="fa fa-users"></i>
					<span>Operator</span>
				  </a>
			  </li>
		  
		  <?php }?>
        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>