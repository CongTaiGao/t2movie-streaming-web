<?php

?>
<?php
    if($alert != ''){
        echo $alert;
    }

?>
<div class="row">
    <!-- Biểu mẫu điền thông tin thêm/cập nhật/xoá -->
    <!-- <div class="col-md-4">
        <h2><?php echo ($review ? "Update Review" : "Add Review"); ?></h2>
        <form method="post" action="index.php?page=reviews">
            <input type="hidden" name="id" value="<?php echo $review ? $review['id'] : ''; ?>">
            <div class="mb-3">
                <label for="movie_id" class="form-label">Movie</label>
                <select class="form-control" id="movie_id" name="movie_id" required>
                    <option value="">Select a movie</option>
                    <?php
                    $movies = pdo_query("SELECT id, title FROM movies");
                    foreach ($movies as $m) {
                        $selected = ($review && $review['movie_id'] == $m['id']) ? 'selected' : '';
                        echo "<option value=\"{$m['id']}\" $selected>{$m['title']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="profile_id" class="form-label">Profile</label>
                <select class="form-control" id="profile_id" name="profile_id" required>
                    <option value="">Select a profile</option>
                    <?php
                    $profiles = pdo_query("SELECT id, profile_name FROM profiles");
                    foreach ($profiles as $p) {
                        $selected = ($review && $review['profile_id'] == $p['id']) ? 'selected' : '';
                        echo "<option value=\"{$p['id']}\" $selected>{$p['profile_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label">Content</label>
                <textarea class="form-control" id="content" name="content"><?php echo $review ? $review['content'] : ''; ?></textarea>
                <script>
                    // Optional script here
                </script>
            </div>
            <div class="mb-3">
                <label for="rating" class="form-label">Rating (0-5)</label>
                <input type="number" step="1" min="0" max="5" class="form-control" id="rating" name="rating" value="<?php echo $review ? $review['rating'] : ''; ?>">
            </div>
            <button type="submit" class="btn btn-primary"><?php echo ($review ? "Update" : "Add"); ?></button>
        </form>
    </div> -->
    <!-- Danh sách các bản ghi đánh giá của người dùng -->
    <div class="col-md-12">
        <h2>Review List</h2>
        <!-- <a href="index.php?page=reviews" class="btn btn-success mb-3">Add Data</a> -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Movie</th>
                    <th>Profile</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $reviews = pdo_query("SELECT r.*, m.title, p.profile_name FROM reviews r JOIN movies m ON r.movie_id=m.id JOIN profiles p ON r.profile_id=p.id");
                foreach ($reviews as $row):
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['profile_name']; ?></td>
                        <td><?php echo $row['rating']; ?></td>
                        <td><?php echo $row['content']; ?></td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td>
                            <!-- Chỉnh sửa đánh giá  -->
                            <!-- <a href="index.php?page=reviews&action=edit&id=<?php// echo $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a> -->
                            <!-- Xóa đánh giá  -->
                            <a href="index.php?page=reviews&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this review?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
