<?php

?>
<?php
    if($alert != ''){
        echo $alert;
    }

?>                             
    <!-- Chỉnh sửa thông tin giới thiệu trang web -->
<div class="container mt-4">
    <h2>Update About</h2>
    <form method="post" action="index.php?page=introedit">
        <div class="mb-3">
            <label for="intro" class="form-label">About Content</label>
            <textarea name="intro" id="intro" class="form-control" rows="10"><?php echo htmlspecialchars($about['intro'] ?? '', ENT_QUOTES); ?></textarea>
            <script>
                CKEDITOR.replace('intro', {
                    filebrowserBrowseUrl: 'view/js/ckfinder/ckfinder.html',
                    filebrowserImageBrowseUrl: 'view/js/ckfinder/ckfinder.html?type=Images',
                    filebrowserUploadUrl: 'view/js/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
                    filebrowserImageUploadUrl: 'view/js/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
                });
            </script>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
