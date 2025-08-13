<nav>
        <ul class="metismenu" id="menu">
        <li class="<?php if($page=='dashboard') {echo 'active';} ?>"><a href="tldashboard.php"><i class="ti-dashboard"></i> <span>Dashboard</span></a></li>
                            
        <li class="<?php if($page=='employee') {echo 'active';} ?>"><a href="manage-employees.php"><i class="ti-id-badge"></i><span>Employee Section</span></a></li>
                        
        <!-- <li class="<?php if($page=='birthday') {echo 'active';} ?>"><a href="birthday.php"><i class="ti-gift"></i> <span>Birthday</span></a></li> -->
        
        <li class="<?php if($page=='manage-holiday') {echo 'active';} ?>"><a href="tlholidays.php"><i class="ti-calendar"></i> <span>Holidays</span></a></li>

        <li class="<?php if($page=='department') {echo 'active';} ?>"><a href="tldepartment.php"><i class="fa fa-th-large"></i> <span>Department Section</span></a></li>
        
        <li class="<?php if($page=='leave') {echo 'active';} ?>"><a href="tlleave-section.php"><i class="fa fa-sign-out"></i> <span>Leave Types</span></a></li>

        <li class="<?php if($page=='manage-leave') {echo 'active';} ?>">
            <a href="javascript:void(0)" aria-expanded="true"><i class="ti-briefcase"></i><span>Manage Leave</span></a>

            <ul class="collapse">
                <li ><a href="pending-history.php"><i class="fa fa-spinner"></i> Pending</a></li>
                <li ><a href="approved-history.php"><i class="fa fa-check"></i> Approved</a></li>
                <li ><a href="declined-history.php"><i class="fa fa-times-circle"></i> Declined</a></li>
                <li ><a href="tlleave-history.php"><i class="fa fa-history"></i> Leave History</a></li>
            </ul>
            
        </li>

        <!-- <li class="<?php if($page=='manage-tl') {echo 'active';} ?>"><a href="manage-tl.php"><i class="fa fa-lock"></i> <span>Manage Team Leader</span></a></li> -->
                            
    </ul>
</nav>