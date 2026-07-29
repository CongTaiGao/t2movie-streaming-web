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
        <h2><?php echo ($movie_id ? "Update Movie - Genre" : "Add Movie - Genre"); ?></h2>
        <form method="post" action="index.php?page=movielist">
            <input type="hidden" name="old_movie_id" value="<?php echo $movie_id ? $movie_id : ''; ?>">
            <input type="hidden" name="old_genre_id" value="<?php echo $genre_id ? $genre_id : ''; ?>">
            <div class="mb-3">
                <label for="movie_id" class="form-label">Movie</label>
                <select class="form-control" id="movie_id" name="movie_id" required>
                    <option value="">Select movie</option>
                    <?php
                    $movies = pdo_query("SELECT id, title FROM movies");
                    foreach ($movies as $m) {
                        $selected = ($movie_id && $movie_id == $m['id']) ? 'selected' : '';
                        echo "<option value=\"{$m['id']}\" $selected>{$m['title']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="genre_id" class="form-label">Genre</label>
                <select class="form-control" id="genre_id" name="genre_id" required>
                    <option value="">Select genre</option>
                    <?php
                    $genres = pdo_query("SELECT id, name FROM genres");
                    foreach ($genres as $g) {
                        $selected = ($genre_id && $genre_id == $g['id']) ? 'selected' : '';
                        echo "<option value=\"{$g['id']}\" $selected>{$g['name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><?php echo ($movie_id ? "Update" : "Add"); ?></button>
        </form>
    </div>
    <!-- Danh sách các bản ghi phim - thể loại -->
    <div class="col-md-8">
        <h2>Movie - Genre List</h2>
        <!-- Nút thêm dữ liệu -->
        <a href="index.php?page=movielist" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Movie</th>
                    <th>Genre</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $movie_genres = pdo_query("SELECT mg.*, m.title, g.name FROM movie_genres mg JOIN movies m ON mg.movie_id=m.id JOIN genres g ON mg.genre_id=g.id");
                foreach ($movie_genres as $row):
                ?>
                    <tr>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td>
                            <!-- Nút chỉnh sửa dữ liệu -->
                            <a href="index.php?page=movielist&action=edit&movie_id=<?php echo $row['movie_id']; ?>&genre_id=<?php echo $row['genre_id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                             <!-- Nút xóa dữ liệu -->
                            <a href="index.php?page=movielist&action=delete&movie_id=<?php echo $row['movie_id']; ?>&genre_id=<?php echo $row['genre_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this entry?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
