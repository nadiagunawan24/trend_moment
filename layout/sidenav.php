<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
<?php

?>
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon">
                <i class="fas fa-store-alt"></i>
                </div>
                <div class="sidebar-brand-text mx-3"> Isani Cosmetic </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Home</span></a>
            </li>

            <?php 
            if ($akun_d['status'] == 'admin') {
            ?>
            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link" href="produk.php">
                    <span>Data Produk</span>
                </a>
            </li>
            <?php 
            }
            ?>
            
            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link" href="peramalan.php">
                    <span>Data Peramalan Produk</span>
                </a>
            </li>

            <?php 
            if ($akun_d['status'] == 'pimpinan') {
            ?>
            <li class="nav-item">
                <a class="nav-link" href="laporan_tahunan.php" target="_blank">
                    <span>Laporan Tahunan</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="laporan_bulanan.php" target="_blank">
                    <span>Laporan Bulanan</span>
                </a>
            </li>
            <?php 
            }
            ?>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->
            
        </ul>