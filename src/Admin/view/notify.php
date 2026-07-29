<?php

?>
<?php
    if($alert != ''){
        echo $alert;
    }

?>
<div class="row">
    <div class="col-md-6">
        <!-- Biểu mẫu điền thông tin thêm/cập nhật/xoá -->
        <h2><?php echo ($event ? "Update Event" : "Add Event"); ?></h2>
        <form method="post" action="index.php?page=new" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $event ? $event['id'] : ''; ?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="<?php echo $event ? $event['title'] : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control"><?php echo $event ? $event['description'] : ''; ?></textarea>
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
                <label class="form-label">Thumbnail Image</label>
                <input type="file" name="thumbnail_url" class="form-control">
                <?php if ($event && $event['thumbnail_url']): ?>
                    <img src="../uploads/new/<?php echo $event['thumbnail_url']; ?>" class="img-thumbnail mt-2" style="max-height: 100px;">
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Source</label>
                <input type="text" name="source" class="form-control" value="<?php echo $event ? $event['source'] : ''; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Link</label>
                <textarea name="link" class="form-control"><?php echo $event ? $event['link'] : ''; ?></textarea>
            </div>
            <!-- <div class="mb-3"> -->
                <!-- <label class="form-label">Type</label> -->
                <!-- <select name="type" class="form-control" required>
                    <option value="">-- Select --</option>
                    <option value="event" <?php //if ($event && $event['type'] == 'event') echo 'selected'; ?>>Event</option>
                    <option value="new" <?php //if ($event && $event['type'] == 'new') echo 'selected'; ?>>News</option>
                </select> -->
            <!-- </div> -->
            <button type="submit" class="btn btn-primary"><?php echo ($event ? "Update" : "Add"); ?></button>
        </form>
    </div>
    <!-- Danh sách các bản ghi tin tức -->
    <div class="col-md-6">
        <h2>News List</h2>
        <!-- Thêm tin tức -->
        <a href="index.php?page=new" class="btn btn-success mb-3">Add Data</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <!-- <th>Type</th> -->
                    <th>Published Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $news = pdo_query("SELECT * FROM news ORDER BY dateupload DESC");
                foreach ($news as $row):
                ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <!-- <td><?php //echo $row['type']; ?></td> -->
                    <td><?php echo $row['dateupload']; ?></td>
                    <td>
                        <!-- Chỉnh sửa tin tức -->
                        <a href="index.php?page=new&action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <!-- Xóa tin tức -->
                        <a href="index.php?page=new&action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
