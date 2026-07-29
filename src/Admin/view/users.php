<?php

?>
<?php
    if($alert != ''){
        echo $alert;
    }

?>
<div class="row">
    <!-- Biểu mẫu điền thông tin thêm/cập nhật/xoá -->
    <div class="col-md-4">
        <h2><?php echo ($user ? "Update User" : "Add User"); ?></h2>
        <form method="post" action="index.php?page=users">
            <input type="hidden" name="id" value="<?php echo $user ? $user['id'] : ''; ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="<?php echo $user ? $user['username'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo $user ? $user['email'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" value="" <?php echo $user ? '' : 'required'; ?>>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo ($user ? "Update" : "Add"); ?></button>
        </form>
    </div>
    <!-- Danh sách các tài khoản người dùng -->
    <div class="col-md-8">
        <h2>User List</h2>
        <!-- Thêm tài khoản -->
        <a href="index.php?page=users" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $users = pdo_query("SELECT * FROM users");
                foreach ($users as $row):
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <!-- Chỉnh sửa tài khoản -->
                            <a href="index.php?page=users&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                            <!-- Xóa tài khoản -->
                            <a href="index.php?page=users&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
