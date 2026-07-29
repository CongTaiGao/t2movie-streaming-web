<?php
error_reporting(0);
ini_set('display_errors', 0);

// 1. Lượt xem mỗi ngày (10 ngày gần nhất)
$rows = pdo_query("SELECT DATE(last_watched) AS day, COUNT(*) AS cnt FROM watch_history WHERE last_watched >= DATE_SUB(CURDATE(), INTERVAL 9 DAY) GROUP BY day ORDER BY day");
// Khởi tạo mảng với các ngày và giá trị 0 nếu không có bản ghi
$viewsLabels = [];
$viewsData   = [];
for ($i = 9; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-{$i} days"));
    $viewsLabels[] = $day;
    $viewsData[$day] = 0;
}
foreach ($rows as $r) {
    $viewsData[$r['day']] = (int)$r['cnt'];
}
$viewsData = array_values($viewsData);

// 2. Top 3 phim được xem nhiều nhất (10 ngày gần nhất)
$topRows = pdo_query(
    "SELECT m.title, COUNT(*) AS cnt
     FROM watch_history w
     JOIN movies m ON w.movie_id = m.id
     WHERE w.last_watched >= DATE_SUB(CURDATE(), INTERVAL 9 DAY)
     GROUP BY m.id
     ORDER BY cnt DESC
     LIMIT 3"
);
$topLabels = array_column($topRows, 'title');
$topData   = array_map(fn($r) => (int)$r['cnt'], $topRows);

// 3. Phân bố Rating 0–5 trong 30 ngày qua
$rateRows = pdo_query(
    "SELECT rating, COUNT(*) AS cnt
     FROM reviews
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
     GROUP BY rating"
);
// Khởi tạo đủ rating từ 0 đến 5
$rateLabels = [];
$rateData   = [];
for ($r = 0; $r <= 5; $r++) {
    $rateLabels[] = (string)$r;
    $rateData[$r] = 0;
}
foreach ($rateRows as $r) {
    $rateData[(int)$r['rating']] = (int)$r['cnt'];
}
$rateData = array_values($rateData);

// Tổng số users
$totalUsers = pdo_query_value("SELECT COUNT(*) FROM users");
// Tổng lượt xem
$totalViews = pdo_query_value("SELECT COUNT(*) FROM watch_history");
$totalMovies = pdo_query_value("SELECT COUNT(*) FROM movies");
?>

