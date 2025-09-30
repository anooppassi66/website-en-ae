  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->

      <!-- Notifications Dropdown Menu -->
     <a href="<?php echo base_url(); ?>admin/logout" class="btn btn-primary btn-block">Logout</a>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?php echo base_url(); ?>admin/index" class="brand-link">
      <span class="brand-text font-weight-light" style="text-align:center;width:100%;display:block;">Water&Shark Admin Panel</span>
    </a>

    <!-- Sidebar  -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
    

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item has-treeview">
            <a href="<?php echo base_url(); ?>admin/index" class="nav-link <?php if($title=='index')
                                     {
                                      echo 'active';
                                      } ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            </li>
            
            
            <li class="nav-item has-treeview <?php if($title=='news')
                                     {
                                      echo 'menu-open';
                                      } ?>" >
            <a class="nav-link <?php if($title=='news')
                                     {
                                      echo 'active';
                                      } ?>" href="<?php echo base_url(); ?>admin/news">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                News
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            </li>
            <li class="nav-item has-treeview <?php if($title=='newsletter')
                                     {
                                      echo 'menu-open';
                                      } ?>" >
            <a class="nav-link <?php if($title=='newsletter')
                                     {
                                      echo 'active';
                                      } ?>" href="<?php echo base_url(); ?>admin/newsletter">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                Newsletter Subscribers
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            </li>
            
             <li class="nav-item has-treeview <?php if($title=='insightdata')
                                     {
                                      echo 'menu-open';
                                      } ?>" >
            <a class="nav-link <?php if($title=='insightdata')
                                     {
                                      echo 'active';
                                      } ?>" href="<?php echo base_url(); ?>admin/insightdata">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Insights Downloaders
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            </li>
   
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>



