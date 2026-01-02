<?php $session = $this->session->userdata('logged_in'); ?>
<!-- Topbar -->
<nav class="navbar navbar-expand topbar mb-4 static-top">

  <!-- Sidebar Toggle (Topbar) -->
  <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars" style="color: #a1a1aa;"></i>
  </button>

  <!-- Page Title -->
  <div class="d-none d-sm-inline-block">
    <h5 style="margin: 0; color: #ffffff; font-weight: 600;">
      <i class="fas fa-microchip mr-2" style="color: #8b5cf6;"></i>
      <?php echo isset($title) ? $title : 'Dashboard'; ?>
    </h5>
  </div>

  <!-- Topbar Navbar -->
  <ul class="navbar-nav ml-auto">

    <!-- Nav Item - User Information -->
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <div class="d-flex align-items-center">
          <div class="user-avatar mr-2" style="width: 36px; height: 36px; background: linear-gradient(135deg, #8b5cf6, #a855f7); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <i class="fas fa-user" style="color: white; font-size: 0.85rem;"></i>
          </div>
          <div class="d-none d-lg-block">
            <span style="color: #ffffff; font-weight: 500;"><?php echo $session["nama_user"] ?></span>
            <br>
            <small style="color: #71717a;">Administrator</small>
          </div>
        </div>
      </a>
      <!-- Dropdown - User Information -->
      <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#profil">
          <i class="fas fa-user fa-sm fa-fw mr-2" style="color: #8b5cf6;"></i>
          Profile
        </a>
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#password">
          <i class="fas fa-lock fa-sm fa-fw mr-2" style="color: #8b5cf6;"></i>
          Change Password
        </a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
          <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2" style="color: #ef4444;"></i>
          Logout
        </a>
      </div>
    </li>

  </ul>

</nav>
<!-- End of Topbar -->