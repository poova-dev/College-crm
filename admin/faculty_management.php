<!doctype html>
<html lang="en">

<head>
    <?php include('includes/head.php') ?>
    <title>Faculty Dashboard</title>
</head>

<?php require '../config/db.php'; ?>

<body data-sidebar="dark">
    <?php include('includes/pre-loader.php') ?>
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

                    <!-- Page Title -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4 class="page-title">Faculty Management</h4>
                        </div>
                    </div>

                    <!-- Faculty Department Summary -->
                    <div class="row">
                        <?php
                        $departments = $conn->query("SELECT department, COUNT(*) AS total FROM teachers GROUP BY department");
                        while ($d = $departments->fetch_assoc()):
                        ?>
                            <div class="col-md-4">
                                <div class="card border shadow">
                                    <div class="card-body">
                                        <h5 class="text-muted"><?= htmlspecialchars($d['department']) ?></h5>
                                        <h3 class="font-weight-bold text-primary"><?= $d['total'] ?> Faculty</h3>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>

                    <!-- Faculty Table -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <h4 class="card-title">All Faculty</h4>
                                <a href="teacher_register.php" class="btn btn-primary">+ Add Faculty</a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Department</th>
                                            <th>Gender</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 1;
                                        $teachers = $conn->query("SELECT * FROM teachers ORDER BY id DESC");
                                        while ($row = $teachers->fetch_assoc()):
                                        ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= htmlspecialchars($row['name']) ?></td>
                                                <td><?= htmlspecialchars($row['email']) ?></td>
                                                <td><?= htmlspecialchars($row['phone']) ?></td>
                                                <td><?= htmlspecialchars($row['department']) ?></td>
                                                <td><?= htmlspecialchars($row['gender']) ?></td>
                                                <td>
                                                    <a href="edit_teacher.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                                    <a href="delete_teacher.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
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
            <?php include('includes/scripts.php') ?>
        </div>
    </div>
</body>
</html>
