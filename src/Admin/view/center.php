<?php

?>

<div class="container py-5">
    <h1 class="text-center mb-4">Website statistics</h1>
    <div class="row g-4">
        <!-- Tổng số người đã đăng ký tài khoản xem phim -->
        <div class="col-4 col-md-2">
            <div class="card text-center h-100 shadow-sm border-0">
                <div class="card-body">
                   <h6 class="card-subtitle mb-2 text-muted">Total Users</h6>
                    <p class="card-text display-6 fw-bold"><?php echo $totalUsers; ?></p>
                </div>
            </div>
        </div>
        <!-- Tổng số lượt xem trên website -->
            <div class="col-4 col-md-2">
                <div class="card text-center h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Total Views</h6>
                        <p class="card-text display-6 fw-bold"><?php echo $totalViews; ?></p>
                    </div>
                </div>
            </div>
            <!-- Tổng số phim đã đăng tải -->
            <div class="col-4 col-md-2">
                <div class="card text-center h-100 shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 text-muted">Total Movies</h6>
                        <p class="card-text display-6 fw-bold"><?php echo $totalMovies; ?></p>
                    </div>
                </div>
            </div>
            <!-- Số lượng view mỗi ngày trong 10 ngày gần nhất -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-header">Daily Views (Last 10 Days)</div>
                    <div class="card-body">
                        <canvas id="viewsChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- Hiển thị 3 phim có số lượng xem nhiều nhất -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-header">Top 3 Most Viewed Movies (Last 10 Days)</div>
                    <div class="card-body">
                        <canvas id="topChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- Hiển thị biểu đồ tròn thống kê mức sao đánh giá -->
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-header">Rating Distribution (0-5 in Last 30 Days)</div>
                    <div class="card-body">
                        <canvas id="rateChart"></canvas>
                    </div>
                </div>
</div>


<script>
    const viewsLabels = <?php echo json_encode($viewsLabels); ?>;
    const viewsData   = <?php echo json_encode($viewsData); ?>;
    const topLabels   = <?php echo json_encode($topLabels); ?>;
    const topData     = <?php echo json_encode($topData); ?>;
    const rateLabels  = <?php echo json_encode($rateLabels); ?>;
    const rateData    = <?php echo json_encode($rateData); ?>;

    // Xử lý biểu đồ lượt xem 10 ngày gần
    new Chart(document.getElementById('viewsChart'), {
        type: 'line', data: { labels: viewsLabels, datasets: [{ label: 'View', data: viewsData, fill: false, tension: 0.1 }] }
    });

    // Xử lý biểu đồ 3 phim xem nhiều nhất
    new Chart(document.getElementById('topChart'), {
        type: 'bar', data: { labels: topLabels, datasets: [{ label: 'View', data: topData }] }
    });

    // Xử lý biểu đồ phân bố số sao đánh giá
    new Chart(document.getElementById('rateChart'), {
        type: 'pie', data: { labels: rateLabels, datasets: [{ label: 'Rating star', data: rateData }] }
    });
</script>


</body>

