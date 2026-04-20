<?php
require '../config/db.php';
include('includes/head.php');
session_start();
?>

<!doctype html>
<html lang="en">
<head>
    <title>Staff Management</title>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>

<body data-sidebar="dark">
    <div id="layout-wrapper">
        <?php include('admin_topbar.php'); ?>
        <div class="vertical-menu">
            <div data-simplebar class="h-100">
                <?php include('admin_sidebar.php'); ?>
            </div>
        </div>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    <h4 class="mb-4">Staff Management</h4>

                    <div class="card">
                        <div class="card-body">
                            <!-- Filter Options -->
                            <form class="row mb-4" method="GET">
                                <div class="col-md-3">
                                    <select name="gender" class="form-select">
                                        <option value="">All Genders</option>
                                        <option value="Male" <?= isset($_GET['gender']) && $_GET['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                        <option value="Female" <?= isset($_GET['gender']) && $_GET['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-select">
                                        <option value="">All Categories</option>
                                        <option value="Government" <?= isset($_GET['category']) && $_GET['category'] == 'Government' ? 'selected' : '' ?>>Government</option>
                                        <option value="Aided" <?= isset($_GET['category']) && $_GET['category'] == 'Aided' ? 'selected' : '' ?>>Aided</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                </div>
                                <div class="col-md-2">
                                    <a href="add_staff.php" class="btn btn-success">+ Add Staff</a>
                                </div>
                            </form>

                            <!-- Staff Table -->
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="staffTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Gender</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>DOB</th>
                                            <th>Department</th>
                                            <th>Category</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT * FROM staff WHERE 1=1";
                                        if (!empty($_GET['gender'])) {
                                            $gender = $conn->real_escape_string($_GET['gender']);
                                            $sql .= " AND gender = '$gender'";
                                        }
                                        if (!empty($_GET['category'])) {
                                            $category = $conn->real_escape_string($_GET['category']);
                                            $sql .= " AND category = '$category'";
                                        }
                                        $sql .= " ORDER BY id DESC";
                                        $result = $conn->query($sql);
                                        $i = 1;
                                        while ($row = $result->fetch_assoc()):
                                        ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td><?= $row['gender'] ?></td>
                                            <td><?= $row['phone'] ?></td>
                                            <td><?= $row['email'] ?></td>
                                            <td><?= $row['dob'] ?></td>
                                            <td><?= $row['department'] ?></td>
                                            <td><?= $row['category'] ?></td>
                                            <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                                            <td>
                                                <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                                <a href="delete_staff.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')" class="btn btn-sm btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php include('includes/footer.php'); ?>
        </div>
    </div>

    <!-- Scripts -->
    <?php include('includes/scripts.php'); ?>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#staffTable').DataTable({
                responsive: true
            });
        });
    </script>
</body>
</html>
