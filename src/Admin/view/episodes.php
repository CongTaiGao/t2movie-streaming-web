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
        <h2><?php echo ($episode ? "Update Episode" : "Add Episode"); ?></h2>
        <form method="post" action="index.php?page=episodes" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $episode ? $episode['id'] : ''; ?>">
            <input type="hidden" name="old_video_url" value="<?php echo $episode ? $episode['video_url'] : ''; ?>">
            <input type="hidden" name="old_thumbnail_url" value="<?php echo $episode ? $episode['thumbnail_url'] : ''; ?>">
            
            <div class="mb-3">
                <label for="movie_id" class="form-label">Movie</label>
                <select class="form-control" id="movie_id" name="movie_id" required>
                    <option value="">Select movie</option>
                    <?php
                    $movies = pdo_query("SELECT id, title FROM movies");
                    foreach ($movies as $m) {
                        $selected = $episode && $episode['movie_id'] == $m['id'] ? 'selected' : '';
                        echo "<option value=\"{$m['id']}\" $selected>{$m['title']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="season_number" class="form-label">Season</label>
                <input type="number" class="form-control" id="season_number" name="season_number" value="<?php echo $episode ? $episode['season_number'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="episode_number" class="form-label">Episode</label>
                <input type="number" class="form-control" id="episode_number" name="episode_number" value="<?php echo $episode ? $episode['episode_number'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo $episode ? $episode['title'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Duration (minutes)</label>
                <input type="number" class="form-control" id="duration" name="duration" value="<?php echo $episode ? $episode['duration'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="video_url" class="form-label">Video (.mp4)</label>
                <input type="file" class="form-control" id="video_url" name="video_url" accept="video/mp4">
                <?php if ($episode && $episode['video_url']): ?>
                    <video src="../uploads/video/movies/<?php echo $episode['video_url']; ?>" controls width="100%"></video>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="thumbnail_url" class="form-label">Thumbnail (.jpg, .png, .webp)</label>
                <input type="file" class="form-control" id="thumbnail_url" name="thumbnail_url" accept="image/*">
                <?php if ($episode && $episode['thumbnail_url']): ?>
                    <img src="../uploads/img/thumbnail/<?php echo $episode['thumbnail_url']; ?>" class="img-fluid mt-2" alt="thumbnail">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="release_date" class="form-label">Release Date</label>
                <input type="date" class="form-control" id="release_date" name="release_date" value="<?php echo $episode ? $episode['release_date'] : ''; ?>">
            </div>

            <button type="submit" class="btn btn-primary"><?php echo ($episode ? "Update" : "Add"); ?></button>
        </form>
    </div>

    <!-- Danh sách các bản ghi dữ liệu tập -->
    <div class="col-md-8">
        <h2>Episode List</h2>
        <!-- Nút thêm tập -->
        <a href="index.php?page=episodes" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Movie</th>
                    <th>Season</th>
                    <th>Episode</th>
                    <th>Title</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $episodes = pdo_query("SELECT e.*, m.title AS movie_title FROM episodes e JOIN movies m ON e.movie_id = m.id");
                foreach ($episodes as $row):
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['movie_title']; ?></td>
                        <td><?php echo $row['season_number']; ?></td>
                        <td><?php echo $row['episode_number']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td>
                             <!-- Nút chỉnh sửa tập -->
                            <a href="index.php?page=episodes&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                            <!-- Nút xóa tập tập -->
                            <a href="index.php?page=episodes&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
