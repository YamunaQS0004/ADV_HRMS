<nav>
        <ul class="metismenu" id="menu">
        <li class="<?php if($page=='dashboard') {echo 'active';} ?>"><a href="dashboard.php"><i class="ti-dashboard"></i> <span>Dashboard</span></a></li>
                            
        <li class="<?php if($page=='employee') {echo 'active';} ?>"><a href="employees.php"><i class="ti-id-badge"></i> <span>Employee Section</span></a></li>
        <li class="<?php if($page=='attendance') {echo 'active';} ?>"><a href="checkin.php"><i class="ti-write"></i> <span>Attendance</span></a></li>
                        
        <li class="<?php if($page=='attendance') {echo 'active';} ?>"><a href="attendance.php"><i class="ti-write"></i> <span>Attendance Register</span></a></li>
        
        <li class="<?php if($page=='payslip') {echo 'active';} ?>"><a href="manage-payslip.php"><i class="ti-receipt"></i> <span>Payroll</span></a></li>

        <li class="<?php if($page=='cumulative') {echo 'active';} ?>"><a href="cumulative-salary.php"><i class="ti-wallet"></i> <span>Cumulative Salary</span></a></li>

        <li class="<?php if($page=='manage-holiday') {echo 'active';} ?>"><a href="manage-holiday.php"><i class="ti-calendar"></i> <span>Holidays</span></a></li>

        <li class="<?php if($page=='document') {echo 'active';} ?>"><a href="view-document.php"><i class="fa fa-file"></i> <span>Document Vault</span></a></li>

        <li class="<?php if($page=='department') {echo 'active';} ?>"><a href="department.php"><i class="fa fa-th-large"></i> <span>Department Section</span></a></li>
        
         <li class="<?php if($page=='leave') {echo 'active';} ?>"><a href="leave-section.php"><i class="fa fa-sign-out"></i> <span>Leave Types</span></a></li>

        <li class="<?php if($page=='manage-leave') {echo 'active';} ?>">
            <a href="javascript:void(0)" aria-expanded="true"><i class="ti-briefcase"></i><span>Manage Leave</span></a>

            <ul class="collapse">
                <li ><a href="pending-history.php"><i class="fa fa-spinner"></i> Pending</a></li>
                <li ><a href="approved-history.php"><i class="fa fa-check"></i> Approved</a></li>
                <li ><a href="declined-history.php"><i class="fa fa-times-circle"></i> Declined</a></li>
                <li ><a href="leave-history.php"><i class="fa fa-history"></i> Leave History</a></li>
            </ul>
            
        </li>

        <!-- <li class="<?php if($page=='manage-admin') {echo 'active';} ?>"><a href="manage-admin.php"><i class="fa fa-lock"></i> <span>Manage Admin</span></a></li> -->
        
        <li class="<?php if($page=='manage-tl') {echo 'active';} ?>"><a href="manage-tl.php"><i class="fa fa-lock"></i> <span>Manage TL/Manager</span></a></li>
        
        <li class="<?php if($page=='reports') {echo 'active';} ?>"><a href="reports.php"><i class="fa fa-file"></i> <span>Reports</span></a></li>
    </ul>
</nav>