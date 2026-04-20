<!doctype html>
<html lang="en">

<head>
    <?php include('includes/head.php') ?>
    <title>staff Dashboard</title>
</head>
<?php
require '../config/db.php';
?>

<body data-sidebar="dark">

    <div id="layout-wrapper">
        <?php include('admin_topbar.php'); ?>
        <div class="vertical-menu">
            <div data-simplebar class="h-100">
                <?php include('admin_sidebar.php'); ?>
            </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Admin Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                        <i class="dripicons-user-plus"></i> Add New Admin
                    </button>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?= $_SESSION['msg_type'] ?> alert-dismissible fade show" role="alert">
                    <?= $_SESSION['message'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>

            <!-- Admin List Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="adminsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Last Login</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM admindata ORDER BY created_at DESC";
                                $result = $conn->query($query);

                                while ($row = $result->fetch_assoc()):
                                ?>
                                    <tr>
                                        <td><?= $row['admin_id'] ?></td>
                                        <td><?= htmlspecialchars($row['full_name']) ?></td>
                                        <td><?= htmlspecialchars($row['email']) ?></td>
                                        <td><?= ucfirst($row['role']) ?></td>
                                        <td><?= $row['last_login'] ? date('M d, Y H:i', strtotime($row['last_login'])) : 'Never' ?></td>
                                        <td>
                                            <span class="badge bg-<?= $row['is_active'] ? 'success' : 'secondary' ?>">
                                                <?= $row['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary edit-admin"
                                                data-id="<?= $row['admin_id'] ?>"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editAdminModal">
                                                <i class="dripicons-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger delete-admin"
                                                data-id="<?= $row['admin_id'] ?>">
                                                <i class="dripicons-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
    </div>

    <!-- Add Admin Modal -->
    <div class="modal fade" id="addAdminModal" tabindex="-1" aria-labelledby="addAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="actions/admin_actions.php" method="POST" id="addAdminForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addAdminModalLabel">Add New Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="superadmin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="moderator">Moderator</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="add_admin">Save Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Admin Modal -->
    <div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="actions/admin_actions.php" method="POST" id="editAdminForm">
                    <input type="hidden" id="edit_admin_id" name="admin_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editAdminModalLabel">Edit Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_full_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Role</label>
                            <select class="form-select" id="edit_role" name="role" required>
                                <option value="superadmin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="moderator">Moderator</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">Active Status</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="update_admin">Update Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <!-- Right Sidebar -->
    <?php include('includes/rightbar.php') ?>
    <!-- /Right-bar -->

    <!-- JAVASCRIPT
    <script>
        <?php include('includes/scripts.php') ?>


        // 1. Initialize DataTable
        $('#adminsTable').DataTable({
            responsive: true,
            order: [
                [0, 'desc']
            ]
        });

        // 2. Edit Admin Button Click - Populate Modal
        $('.edit-admin').click(function() {
            var adminId = $(this).data('id');

            $.ajax({
                url: 'actions/admin_actions.php',
                type: 'GET',
                data: {
                    get_admin: 1,
                    admin_id: adminId
                },
                dataType: 'json',
                success: function(response) {
                    $('#edit_admin_id').val(response.admin_id);
                    $('#edit_full_name').val(response.full_name);
                    $('#edit_email').val(response.email);
                    $('#edit_role').val(response.role);
                    $('#edit_is_active').prop('checked', response.is_active == 1);
                }
            });
        });

        // 3. Delete Admin Button Click
        $('.delete-admin').click(function() {
            if (confirm('Are you sure you want to delete this admin?')) {
                var adminId = $(this).data('id');
                var row = $(this).closest('tr');

                $.ajax({
                    url: 'actions/admin_actions.php',
                    type: 'POST',
                    data: {
                        delete_admin: 1,
                        admin_id: adminId
                    },
                    success: function(response) {
                        response = JSON.parse(response);
                        if (response.status == 'success') {
                            row.fadeOut(300, function() {
                                $(this).remove();
                            });
                            alert(response.message);
                        } else {
                            alert(response.message);
                        }
                    }
                });
            }
        });
    </script>  -->
</body>

</html>