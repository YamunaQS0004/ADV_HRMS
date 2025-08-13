<?php
session_start();
error_reporting(0);
include('../admin/includes/dbconn.php');
if (strlen($_SESSION['alogin']) == 0) {
    header('location:index.php');
} else {
    if (isset($_GET['del'])) {
        $id = $_GET['del'];
        $sql = "DELETE from  tbldepartments  WHERE id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_STR);
        $query->execute();
        $msg = "The selected department has been deleted";
    }

?>

    <!doctype html>
    <html class="no-js" lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>HRMS - Admin Panel</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="shortcut icon" type="image/png" href="../admin/assets/images/icon/favicon.ico">
        <link rel="stylesheet" href="../admin/assets/css/bootstrap.min.css">
        <link rel="stylesheet" href="../admin/assets/css/font-awesome.min.css">
        <link rel="stylesheet" href="../admin/assets/css/themify-icons.css">
        <link rel="stylesheet" href="../admin/assets/css/metisMenu.css">
        <link rel="stylesheet" href="../admin/assets/css/owl.carousel.min.css">
        <link rel="stylesheet" href="../admin/assets/css/slicknav.min.css">
        <!-- amchart css -->
        <link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />
        <!-- Start datatable css -->
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.18/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.jqueryui.min.css">
        <!-- others css -->
        <link rel="stylesheet" href="../admin/assets/css/typography.css">
        <link rel="stylesheet" href="../admin/assets/css/default-css.css">
        <link rel="stylesheet" href="../admin/assets/css/styles.css">
        <link rel="stylesheet" href="../admin/assets/css/responsive.css">
        <!-- modernizr css -->
        <script src="../admin/assets/js/vendor/modernizr-2.8.3.min.js"></script>
    </head>

    <body>
        <!-- preloader area start -->
        <!-- <div id="preloader">
        <div class="loader"></div>
    </div> -->
        <!-- preloader area end -->

        <div class="page-container">
            <!-- sidebar menu area start -->
            <div class="sidebar-menu">
                <div class="sidebar-header">
                    <div class="logo">
                        <a href="dashboard.php"><img src="../admin/assets/images/icon/logo.png" alt="logo"></a>
                    </div>
                </div>
                <div class="main-menu">
                    <div class="menu-inner">
                        <?php
                        $page = 'department';
                        include '../admin/includes/admin-sidebar.php';
                        ?>
                    </div>
                </div>
            </div>
            <!-- sidebar menu area end -->
            <!-- main content area start -->
            <div class="main-content">
                <!-- header area start -->
                <div class="header-area">
                    <div class="row align-items-center">
                        <!-- nav and search button -->
                        <div class="col-md-6 col-sm-8 clearfix">
                            <div class="nav-btn pull-left">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                        </div>
                        <!-- profile info & task notification -->
                        <div class="col-md-6 col-sm-4 clearfix">
                            <ul class="notification-area pull-right">
                                <li id="full-view"><i class="ti-fullscreen"></i></li>
                                <li id="full-view-exit"><i class="ti-zoom-out"></i></li>

                                <!-- Notification bell -->
                                <?php include '../admin/includes/admin-notification.php' ?>

                            </ul>
                        </div>
                    </div>
                </div>
                <!-- header area end -->
                <!-- page title area start -->
                <div class="page-title-area">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <div class="breadcrumbs-area clearfix">
                                <h4 class="page-title pull-left">Department Section</h4>
                                <ul class="breadcrumbs pull-left">
                                    <li><a href="dashboard.php">Home</a></li>
                                    <li><span>Department Management</span></li>

                                </ul>
                            </div>
                        </div>

                        <div class="col-sm-6 clearfix">
                            <div class="user-profile pull-right" style="display: flex; align-items: center; gap: 10px;">
                                <img class="avatar user-thumb" src="../admin/assets/images/admin.png" alt="avatar"
                                    style="width: 40px; height: 40px; border-radius: 50%;">
                                <a href="index.php" class="btn btn-primary" style="background-color: #8914fe;border-color: #8914fe;">Log Out</a>
                            </div>
                        </div>
                </div>
                <!-- page title area end -->
                <div class="main-content-inner">


                    <!-- row area start -->
                    <div class="row">
                        <!-- Dark table start -->
                        <div class="col-12 mt-5">

                            <div class="card">


                                <?php if ($error) { ?><div class="alert alert-danger alert-dismissible fade show"><strong>Info: </strong><?php echo htmlentities($error); ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>

                                    </div><?php } else if ($msg) { ?><div class="alert alert-success alert-dismissible fade show"><strong>Info: </strong><?php echo htmlentities($msg); ?>
                                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div><?php } ?>

                                
                                                <div class="card-body">
                                                    <div class="data-tables datatable-dark">
                                                        <center><a href="add-department.php" class="btn btn-sm btn-info">Add New Department</a></center>
                                                        <table id="dataTable3" class="table table-hover table-striped text-center">
                                                            <thead class="text-capitalize">
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Department</th>
                                                                    <th>Code</th>
                                                                    <th>Created Date</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $sql = "SELECT * from tbldepartments";
                                                                $query = $dbh->prepare($sql);
                                                                $query->execute();
                                                                $results = $query->fetchAll(PDO::FETCH_OBJ);
                                                                $cnt = 1;
                                                                if ($query->rowCount() > 0) {
                                                                    foreach ($results as $result) {
                                                                ?>
                                                                        <tr id="row-<?php echo htmlentities($result->id); ?>">
                                                                            <td><?php echo htmlentities($cnt); ?></td>
                                                                            <td>
                                                                                <span id="dept-name-<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->DepartmentName); ?></span>
                                                                                <input type="text" id="edit-dept-name-<?php echo htmlentities($result->id); ?>" value="<?php echo htmlentities($result->DepartmentName); ?>" style="display:none;">
                                                                            </td>
                                                                            <td>
                                                                                <span id="dept-code-<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->DepartmentCode); ?></span>
                                                                                <input type="text" id="edit-dept-code-<?php echo htmlentities($result->id); ?>" value="<?php echo htmlentities($result->DepartmentCode); ?>" style="display:none;">
                                                                            </td>
                                                                            <td><?php echo htmlentities($result->CreationDate); ?></td>
                                                                            <td>
                                                                                <a href="#" class="edit-btn" data-id="<?php echo htmlentities($result->id); ?>">
                                                                                    <i class="fa fa-edit" style="color:green"></i>
                                                                                </a>&nbsp;&nbsp;
                                                                                <a href="#" class="delete-btn" data-id="<?php echo htmlentities($result->id); ?>">
                                                                                    <i class="fa fa-trash" style="color:red"></i>
                                                                                </a>&nbsp;&nbsp;
                                                                                <a href="#" class="save-btn" data-id="<?php echo htmlentities($result->id); ?>" style="display:none;">
                                                                                    <i class="fa fa-save" style="color:blue"></i>
                                                                                </a>
                                                                                <a href="#" class="cancel-btn" data-id="<?php echo htmlentities($result->id); ?>" style="display:none;">
                                                                                    <i class="fa fa-times" style="color:orange"></i>
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                <?php
                                                                        $cnt++;
                                                                    }
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        const editButtons = document.querySelectorAll('.edit-btn');
                                                        const saveButtons = document.querySelectorAll('.save-btn');
                                                        const deleteButtons = document.querySelectorAll('.delete-btn');
                                                        const cancelButtons = document.querySelectorAll('.cancel-btn');

                                                        editButtons.forEach(btn => {
                                                            btn.addEventListener('click', function(e) {
                                                                e.preventDefault();
                                                                const id = this.dataset.id;
                                                                const row = document.getElementById(`row-${id}`);
                                                                row.querySelector(`#dept-name-${id}`).style.display = 'none';
                                                                row.querySelector(`#dept-code-${id}`).style.display = 'none';
                                                                row.querySelector(`#edit-dept-name-${id}`).style.display = 'inline';
                                                                row.querySelector(`#edit-dept-code-${id}`).style.display = 'inline';
                                                                this.style.display = 'none';
                                                                row.querySelector('.delete-btn').style.display = 'none';
                                                                row.querySelector('.save-btn').style.display = 'inline';
                                                                row.querySelector('.cancel-btn').style.display = 'inline';
                                                            });
                                                        });

                                                        saveButtons.forEach(btn => {
                                                            btn.addEventListener('click', function(e) {
                                                                e.preventDefault();
                                                                const id = this.dataset.id;
                                                                const row = document.getElementById(`row-${id}`);
                                                                const newName = row.querySelector(`#edit-dept-name-${id}`).value;
                                                                const newCode = row.querySelector(`#edit-dept-code-${id}`).value;

                                                                // AJAX call to save data
                                                                fetch('save_department.php', {
                                                                        method: 'POST',
                                                                        headers: {
                                                                            'Content-Type': 'application/json',
                                                                        },
                                                                        body: JSON.stringify({
                                                                            id: id,
                                                                            name: newName,
                                                                            code: newCode
                                                                        }),
                                                                    })
                                                                    .then(response => response.json())
                                                                    .then(result => {
                                                                        if (result.success) {
                                                                            row.querySelector(`#dept-name-${id}`).textContent = newName;
                                                                            row.querySelector(`#dept-code-${id}`).textContent = newCode;
                                                                            toggleEditMode(id, false);
                                                                            alert('Department updated successfully');
                                                                        } else {
                                                                            alert('Error updating department');
                                                                        }
                                                                    })
                                                                    .catch(error => {
                                                                        console.error('Error:', error);
                                                                        alert('Error updating department');
                                                                    });
                                                            });
                                                        });

                                                        deleteButtons.forEach(btn => {
                                                            btn.addEventListener('click', function(e) {
                                                                e.preventDefault();
                                                                if (confirm('Are you sure you want to delete this department?')) {
                                                                    const id = this.dataset.id;

                                                                    // AJAX call to delete data
                                                                    fetch('delete_department.php', {
                                                                            method: 'POST',
                                                                            headers: {
                                                                                'Content-Type': 'application/json',
                                                                            },
                                                                            body: JSON.stringify({
                                                                                id: id
                                                                            }),
                                                                        })
                                                                        .then(response => response.json())
                                                                        .then(result => {
                                                                            if (result.success) {
                                                                                document.getElementById(`row-${id}`).remove();
                                                                                alert('Department deleted successfully');
                                                                            } else {
                                                                                alert('Error deleting department');
                                                                            }
                                                                        })
                                                                        .catch(error => {
                                                                            console.error('Error:', error);
                                                                            alert('Error deleting department');
                                                                        });
                                                                }
                                                            });
                                                        });

                                                        cancelButtons.forEach(btn => {
                                                            btn.addEventListener('click', function(e) {
                                                                e.preventDefault();
                                                                const id = this.dataset.id;
                                                                toggleEditMode(id, false);
                                                            });
                                                        });

                                                        function toggleEditMode(id, editMode) {
                                                            const row = document.getElementById(`row-${id}`);
                                                            row.querySelector(`#dept-name-${id}`).style.display = editMode ? 'none' : 'inline';
                                                            row.querySelector(`#dept-code-${id}`).style.display = editMode ? 'none' : 'inline';
                                                            row.querySelector(`#edit-dept-name-${id}`).style.display = editMode ? 'inline' : 'none';
                                                            row.querySelector(`#edit-dept-code-${id}`).style.display = editMode ? 'inline' : 'none';
                                                            row.querySelector('.edit-btn').style.display = editMode ? 'none' : 'inline';
                                                            row.querySelector('.delete-btn').style.display = editMode ? 'none' : 'inline';
                                                            row.querySelector('.save-btn').style.display = editMode ? 'inline' : 'none';
                                                            row.querySelector('.cancel-btn').style.display = editMode ? 'inline' : 'none';
                                                        }
                                                    });
                                                </script>
                                                <!-- jquery latest version -->
                                                <script src="../admin/assets/js/vendor/jquery-2.2.4.min.js"></script>
                                                <!-- bootstrap 4 js -->
                                                <script src="../admin/assets/js/popper.min.js"></script>
                                                <script src="../admin/assets/js/bootstrap.min.js"></script>
                                                <script src="../admin/assets/js/owl.carousel.min.js"></script>
                                                <script src="../admin/assets/js/metisMenu.min.js"></script>
                                                <script src="../admin/assets/js/jquery.slimscroll.min.js"></script>
                                                <script src="../admin/assets/js/jquery.slicknav.min.js"></script>

                                                <!-- start chart js -->
                                                <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
                                                <!-- start highcharts js -->
                                                <script src="https://code.highcharts.com/highcharts.js"></script>
                                                <!-- start zingchart js -->
                                                <script src="https://cdn.zingchart.com/zingchart.min.js"></script>
                                                <script>
                                                    zingchart.MODULESDIR = "https://cdn.zingchart.com/modules/";
                                                    ZC.LICENSE = ["569d52cefae586f634c54f86dc99e6a9", "ee6b7db5b51705a13dc2339db3edaf6d"];
                                                </script>
                                                <!-- all line chart activation -->
                                                <script src="admin/assets/js/line-chart.js"></script>
                                                <!-- all pie chart -->
                                                <script src="admin/assets/js/pie-chart.js"></script>

                                                <!-- Start datatable js -->
                                                <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>
                                                <script src="https://cdn.datatables.net/1.10.18/js/jquery.dataTables.min.js"></script>
                                                <script src="https://cdn.datatables.net/1.10.18/js/dataTables.bootstrap4.min.js"></script>
                                                <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
                                                <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap.min.js"></script>

                                                <!-- others plugins -->
                                                <script src="../admin/assets/js/plugins.js"></script>
                                                <script src="../admin/assets/js/scripts.js"></script>
    </body>

    </html>

<?php } ?>