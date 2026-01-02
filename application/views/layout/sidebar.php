<!-- Sidebar -->
<?php 
$current_url = uri_string();
$is_dashboard = empty($current_url) || $current_url === 'dashboard';
$is_apps = (strpos($current_url, 'apps') !== false);
$is_huawei = (strpos($current_url, 'huawei') !== false);
$is_dailyreport = (strpos($current_url, 'dailyreport') !== false);
?>
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo site_url('/') ?>">
    <div class="sidebar-brand-icon">
      <i class="fas fa-network-wired"></i>
    </div>
    <div class="sidebar-brand-text mx-3">BARCODE generator</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item <?php echo $is_dashboard ? 'active' : ''; ?>">
    <a class="nav-link <?php echo $is_dashboard ? 'active' : ''; ?>" href="<?php echo site_url('/') ?>">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">
  
  <!-- Nav Item - Daily Report -->
  <li class="nav-item <?php echo $is_dailyreport ? 'active' : ''; ?>">
    <a class="nav-link <?php echo $is_dailyreport ? 'active' : ''; ?>" href="<?php echo site_url('/dailyreport') ?>">
      <i class="fas fa-fw fa-calendar-check"></i>
      <span>Daily Report</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">
  
  <!-- Heading -->
  <div class="sidebar-heading" style="color: #71717a; font-size: 0.7rem; padding: 1rem 1.25rem 0.5rem; text-transform: uppercase; letter-spacing: 0.1em;">
    Products
  </div>
  
  <li class="nav-item <?php echo $is_apps ? 'active' : ''; ?>">
    <a class="nav-link <?php echo $is_apps ? 'active' : ''; ?>" href="<?php echo site_url('/apps') ?>">
      <i class="fas fa-fw fa-microchip"></i>
      <span>ZTE</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">
  
  <li class="nav-item <?php echo $is_huawei ? 'active' : ''; ?>">
    <a class="nav-link <?php echo $is_huawei ? 'active' : ''; ?>" href="<?php echo site_url('/huawei') ?>">
      <i class="fas fa-fw fa-server"></i>
      <span>Huawei</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider d-none d-md-block">

  <!-- Sidebar Toggler (Sidebar) -->
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>

</ul>
<!-- End of Sidebar -->

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
  <!-- Main Content -->
  <div id="content">