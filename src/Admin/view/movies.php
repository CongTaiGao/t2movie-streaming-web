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
        <h2><?php echo ($movie ? "Update Movie" : "Add Movie"); ?></h2>
        <form method="post" action="index.php?page=movies" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $movie ? $movie['id'] : ''; ?>">
            <input type="hidden" name="old_poster_url" value="<?php echo $movie ? $movie['poster_url'] : ''; ?>">
            <input type="hidden" name="old_thumbnail_url" value="<?php echo $movie ? $movie['thumbnail_url'] : ''; ?>">
            <input type="hidden" name="old_trailer_url" value="<?php echo $movie ? $movie['trailer_url'] : ''; ?>">
            <input type="hidden" name="old_video_url" value="<?php echo $movie ? $movie['video_url'] : ''; ?>">

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?php echo $movie ? $movie['title'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description"><?php echo $movie ? $movie['description'] : ''; ?></textarea>
                <script>
                    CKEDITOR.replace('description', {
                        filebrowserBrowseUrl: 'view/js/ckfinder/ckfinder.html',
                        filebrowserImageBrowseUrl: 'view/js/ckfinder/ckfinder.html?type=Images',
                        filebrowserUploadUrl: 'view/js/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
                        filebrowserImageUploadUrl: 'view/js/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
                    });
                </script>
            </div>

            <div class="mb-3">
                <label for="release_year" class="form-label">Release Year</label>
                <input type="number" class="form-control" id="release_year" name="release_year" value="<?php echo $movie ? $movie['release_year'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Duration (minutes)</label>
                <input type="number" class="form-control" id="duration" name="duration" value="<?php echo $movie ? $movie['duration'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="language" class="form-label">Language</label>
                <input type="text" class="form-control" id="language" name="language" value="<?php echo $movie ? $movie['language'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="country" class="form-label">Country</label>
                <input type="text" class="form-control" id="country" name="country" value="<?php echo $movie ? $movie['country'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="age_rating" class="form-label">Age Rating</label>
                <input type="text" class="form-control" id="age_rating" name="age_rating" value="<?php echo $movie ? $movie['age_rating'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="poster_url" class="form-label">Poster Image (.jpg, .png, .webp)</label>
                <input type="file" class="form-control" id="poster_url" name="poster_url" accept="image/*">
                <?php if ($movie && $movie['poster_url']): ?>
                    <img src="../uploads/img/poster/<?php echo $movie['poster_url']; ?>" class="img-fluid mt-2" alt="poster">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="thumbnail_url" class="form-label">Thumbnail (.jpg, .png, .webp)</label>
                <input type="file" class="form-control" id="thumbnail_url" name="thumbnail_url" accept="image/*">
                <?php if ($movie && $movie['thumbnail_url']): ?>
                    <img src="../uploads/img/thumbnail/<?php echo $movie['thumbnail_url']; ?>" class="img-fluid mt-2" alt="thumbnail">
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="trailer_url" class="form-label">Trailer File (.mp4)</label>
                <input type="file" class="form-control" id="trailer_url" name="trailer_url" accept="video/mp4">
                <?php if ($movie && $movie['trailer_url']): ?>
                    <video src="../uploads/video/trailer/<?php echo $movie['trailer_url']; ?>" controls width="100%"></video>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="video_url" class="form-label">Main Video (.mp4)</label>
                <input type="file" class="form-control" id="video_url" name="video_url" accept="video/mp4">
                <?php if ($movie && $movie['video_url']): ?>
                    <video src="../uploads/video/movies/<?php echo $movie['video_url']; ?>" controls width="100%"></video>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="trailer_url_yt" class="form-label">YouTube Trailer URL</label>
                <input type="text" class="form-control" id="trailer_url_yt" name="trailer_url_yt" value="<?php echo $movie ? $movie['trailer_url_yt'] : ''; ?>">
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select class="form-control" id="type" name="type">
                    <option value="movie" <?php echo $movie && $movie['type'] == 'movie' ? 'selected' : ''; ?>>Movie</option>
                    <option value="series" <?php echo $movie && $movie['type'] == 'series' ? 'selected' : ''; ?>>Series</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><?php echo ($movie ? "Update" : "Add"); ?></button>
        </form>
    </div>
    
    <!-- Danh sách các bản ghi phim -->
    <div class="col-md-8">
        <h2>Movie List</h2>
        <!-- Nút thêm phim -->
        <a href="index.php?page=movies" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Year</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $movies_list = pdo_query("SELECT * FROM movies"); ?>
                <?php foreach ($movies_list as $row): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>
                        <td><?php echo $row['release_year']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td>
                            <!-- Nút chỉnh sửa phim -->
                            <a href="index.php?page=movies&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                            <!-- Nút xóa phim -->
                            <a href="index.php?page=movies&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>



