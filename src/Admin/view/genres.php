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
        <h2><?php echo ($genre ? "Update Genre" : "Add Genre"); ?></h2>
        <form method="post" action="index.php?page=genres">
            <input type="hidden" name="id" value="<?php echo $genre ? $genre['id'] : ''; ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Genre Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $genre ? $genre['name'] : ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo ($genre ? "Update" : "Add"); ?></button>
        </form>
    </div>
    <div class="col-md-8">
        <!-- Danh sách các thể loại -->
        <h2>Genre List</h2>
        <!-- Nút thêm thể loại -->
        <a href="index.php?page=genres" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Genre Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $genres = pdo_query("SELECT * FROM genres");
                foreach ($genres as $row):
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>
                            <!-- Chỉnh sửa các danh mục thể loại  -->
                            <a href="index.php?page=genres&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                            <!-- xóa các danh mục thể loại  -->
                            <a href="index.php?page=genres&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
