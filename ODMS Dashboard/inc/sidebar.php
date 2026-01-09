<?php $activePage = basename($_SERVER['PHP_SELF'], ".php");?>
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-text mx-3" style="font-size:12px;">Online Demography Management System</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <?php if($user_type === "Admin"){ ?>
        <!-- Nav Item - Dashboard -->
        <li class="nav-item <?= ($activePage == 'index') ? 'active':''; ?>">
            <a class="nav-link" href="index.php">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <div class="sidebar-heading">Pages</div>

        <li class="nav-item <?= ($activePage == 'all_employee') ? 'active':''; ?>"><a class="nav-link" href="all_employee.php"><i class="bi bi-people-fill"></i><span> Employees</span></a></li>
        <li class="nav-item  <?= ($activePage == 'all_member'); ?>"><a class="nav-link" href="all_member.php"><i class="fas fa-users fa-2x"></i><span> All Members</span></a></li>
        <li class="nav-item <?= ($activePage == 'feedback') ? 'active':''; ?>"><a class="nav-link" href="feedback.php"><i class="fas fa-clipboard-list fa-2x"></i> <span>Feedbacks</span></a></li>
    
    <?php } elseif($user_type === "Employee"){ ?>
         <!-- Heading -->
        <div class="sidebar-heading">Pages</div>

        <li class="nav-item <?= ($activePage == 'all_member' || $activePage == 'add_member' || $activePage == 'view_member') ? 'active':''; ?>">
            <a class="nav-link collapsed" href="" data-toggle="collapse" data-target="#collapseUser" aria-expanded="false" aria-controls="collapseUser">
            <i class="fas fa-users fa-2x"></i>
                <span>Members</span>
            </a>
            <div id="collapseUser" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar" style="">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="all_member.php">All Members</a>
                    <a class="collapse-item" href="pending_member.php">Pending Members</a>
            </div>
        </li>
    <?php } else {?>

    <!-- Heading -->
    <div class="sidebar-heading">Pages</div>
    <!-- <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReports" aria-expanded="false" aria-controls="collapseReports">
            <i class="bi bi-pencil-square"></i>
            <span>Reports Page</span>
        </a>
        <div id="collapseReports" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar" style="">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="">Birth Rate</a>
                <a class="collapse-item" href="">Education Rate</a>
                <a class="collapse-item" href="">Employee Rate</a>
                <a class="collapse-item" href="">Marital Status Rate</a>
                <a class="collapse-item" href="">Age Rate</a>
                <a class="collapse-item" href="">Death Rate</a>
        </div>
    </li> -->

    <li class="nav-item <?= ($activePage == 'all_member' || $activePage == 'add_member' || $activePage == 'view_member') ? 'active':''; ?>">
        <a class="nav-link collapsed" href="" data-toggle="collapse" data-target="#collapseUser" aria-expanded="false" aria-controls="collapseUser">
        <i class="fas fa-users fa-2x"></i>
            <span>Member</span>
        </a>
        <div id="collapseUser" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar" style="">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="all_member.php">All Member</a>
                <a class="collapse-item" href="add_member.php">Add Member</a>
        </div>
    </li>

    <li class="nav-item <?= ($activePage == 'feedback') ? 'active':''; ?>"><a class="nav-link" href="feedback.php"><i class="fas fa-clipboard-list fa-2x"></i> <span>Feedback</span></a></li>
    <li class="nav-item <?= ($activePage == 'death_information') ? 'active':''; ?>"><a class="nav-link" href="death_information.php"><i class="bi bi-person-fill-x"></i> <span>Death Information</span></a></li>
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <?php }?>

</ul>