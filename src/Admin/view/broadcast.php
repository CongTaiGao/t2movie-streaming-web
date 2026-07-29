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
        <h2><?php echo ($broadcast ? "Update Broadcast" : "Add Broadcast"); ?></h2>
        <form method="post" action="index.php?page=broadcast">
            <input type="hidden" name="id" value="<?php echo $broadcast ? $broadcast['id'] : ''; ?>">
            <div class="mb-3">
                <label for="movie_id" class="form-label">Movie</label>
                <select class="form-control" id="movie_id" name="movie_id" required>
                    <option value="">Select movie</option>
                    <?php
                    $movies = pdo_query("SELECT id, title FROM movies");
                    foreach ($movies as $m) {
                        $selected = ($broadcast && $broadcast['movie_id'] == $m['id']) ? 'selected' : '';
                        echo "<option value=\"{$m['id']}\" $selected>{$m['title']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo ($broadcast ? "Update" : "Add"); ?></button>
        </form>
    </div>
    <!-- Danh sách các phim đang được quảng bá -->
    <div class="col-md-8">
        <h2>Broadcast List</h2>
        <!-- Thêm phim vào danh sách quảng bá -->
        <a href="index.php?page=broadcast" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Movie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $broadcasts = pdo_query("SELECT b.*, m.title FROM broadcast b JOIN movies m ON b.movie_id = m.id");
                foreach ($broadcasts as $row):
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td>
                            <!-- Thay đổi phim quảng bá -->
                            <a href="index.php?page=broadcast&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                            <!--  Xóa khỏi danh sách quảng bá -->
                            <a href="index.php?page=broadcast&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
