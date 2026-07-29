-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 24, 2025 lúc 01:03 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `t2movies`
--
CREATE DATABASE IF NOT EXISTS `t2movies` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `t2movies`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `about`
--

CREATE TABLE `about` (
  `id` int(11) NOT NULL,
  `intro` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `about`
--

INSERT INTO `about` (`id`, `intro`) VALUES
(1, '<p>&nbsp;</p>\r\n\r\n<p>Dự &aacute;n// Project: <strong>Trang web xem phim trực tuyến (Streaming video website)</strong></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Thực hiện bởi:&nbsp; <strong>Cao Th&ocirc;ng Th&aacute;i</strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;MSSV: <strong>52300254</strong></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>L&yacute; do chọn đề t&agrave;i&nbsp;</strong></p>\r\n\r\n<p>Hiện nay với sự b&ugrave;ng nổ về mạng 5G, việc truy cập internet ng&agrave;y c&agrave;ng được tiếp cận một c&aacute;ch dễ d&agrave;ng v&agrave; gần gũi hơn bao giờ hết. Do đ&oacute; m&agrave; nhu cầu sử dụng c&aacute;c dịch vụ tại chỗ đang được nhiều người d&ugrave;ng quan t&acirc;m, ch&uacute; trọng như s&agrave;n thương mại điện tử, giao dịch trực tuyến&hellip; V&agrave; nhu cầu xem phim trực tuyến cũng kh&ocirc;ng phải l&agrave; ngoại lệ khi c&aacute;c phần cứng của c&aacute;c thiết bị c&ocirc;ng nghệ kh&ocirc;ng ngừng trau chuốt c&aacute;c trải nghiệm người d&ugrave;ng như chất lượng m&agrave;u sắc h&igrave;nh ảnh sống động, &acirc;m thanh ch&acirc;n thật v&agrave; tiện lợi cho cảm gi&aacute;c giải trị rạp mini tại chỗ. Để tận dụng được những t&agrave;i nguy&ecirc;n c&oacute; sẵn m&agrave; người d&ugrave;ng đang c&oacute;, trang web xem phim trực tuyến l&agrave; một giải ph&aacute;p đ&aacute;p ứng c&aacute;c ti&ecirc;u ch&iacute; c&aacute;c dịch vụ tr&ecirc;n internet v&agrave; l&agrave; một trong những sản phẩm cạnh tranh thực tế mạnh mẽ khi đ&ograve;i hỏi phải cập nhật li&ecirc;n tục, bảo tr&igrave; nhanh v&agrave; sự ổn định cao để kh&ocirc;ng g&acirc;y ngắt quảng trải nghiệm người d&ugrave;ng.</p>\r\n\r\n<p><strong>Phạm vi nghi&ecirc;n cứu</strong></p>\r\n\r\n<p>- Cung cấp c&aacute;c chức năng xem phim trực tuyến như:</p>\r\n\r\n<ol>\r\n	<li>Đăng nhập/ đăng k&yacute; t&agrave;i khoản</li>\r\n	<li>Ph&acirc;n bố phim theo danh mục thế loại</li>\r\n	<li>Xem th&ocirc;ng tin chi tiết phim</li>\r\n	<li>Ph&aacute;t phim trực tuyến</li>\r\n	<li>Lưu lại lịch sử xem phim người d&ugrave;ng</li>\r\n	<li>Đ&aacute;nh gi&aacute; phim</li>\r\n	<li>Quản trị vi&ecirc;n c&oacute; thể quản l&yacute; nội dung như th&ecirc;m, chỉnh sửa, x&oacute;a phim&hellip;</li>\r\n</ol>\r\n\r\n<p>- Th&ecirc;m c&aacute;c dữ liệu phim, h&igrave;nh ảnh từ c&aacute;c nguồn kh&aacute;c nhau tr&ecirc;n internet để minh họa trang web</p>\r\n\r\n<p>- Hệ thống chưa y&ecirc;u cầu phải mua c&aacute;c g&oacute;i dịch vụ phim</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>***Lưu &yacute;: C&aacute;c th&ocirc;ng tin dữ liệu phim c&oacute; thể chứa bản quyền từ c&aacute;c h&atilde;ng phim nhưng chỉ nhằm mục đ&iacute;ch trong phạm vi học thuật v&agrave; kh&ocirc;ng c&oacute; &yacute; định n&agrave;o kh&aacute;c n&ecirc;n kh&ocirc;ng chia sẻ ra ngo&agrave;i</strong></p>\r\n');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `fullname` varchar(255) NOT NULL DEFAULT '''defaultname'''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `fullname`) VALUES
(1, '52300254', '$2y$10$Vu4wqJuL4GUDR7Ft.8/cQ.GF8xttCDHT2rKvfjJArtkYAkPeO3Yle', 'Nguyen van A');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `broadcast`
--

CREATE TABLE `broadcast` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `broadcast`
--

INSERT INTO `broadcast` (`id`, `movie_id`) VALUES
(7, 2),
(8, 8);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `episodes`
--

CREATE TABLE `episodes` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `season_number` int(11) NOT NULL,
  `episode_number` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `duration` int(11) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `episodes`
--

INSERT INTO `episodes` (`id`, `movie_id`, `season_number`, `episode_number`, `title`, `duration`, `video_url`, `thumbnail_url`, `release_date`, `created_at`, `updated_at`) VALUES
(1, 11, 1, 1, 'S1EP1 Tho bay mau', 30, 'movies1.mp4', 'thumbnail33.jpg', NULL, '2025-03-26 16:28:02', '2025-05-23 17:51:31'),
(2, 11, 2, 1, 'S2EP1 Tho Bay Mau', 30, 'movies1.mp4', 'thumbnail34.png', NULL, '2025-03-26 16:39:50', '2025-05-23 18:05:19'),
(3, 11, 2, 2, 'S2EP2 Tho Bay Mau', 25, 'movies1.mp4', 'thumbnail34.png', NULL, '2025-03-26 17:57:46', '2025-05-23 18:05:27'),
(12, 7, 1, 1, 'S2EP1', 120, 'movies1.mp4', '682c1b16f14ee_thumbnail8.jpg', '2025-02-04', '2025-05-20 06:03:03', '2025-05-23 18:05:39');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(1, 'Movies'),
(2, 'TV-Series'),
(3, 'Upcoming');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `release_year` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `language` varchar(50) NOT NULL,
  `country` varchar(100) NOT NULL,
  `age_rating` varchar(10) NOT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `thumbnail_url` varchar(255) NOT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) NOT NULL,
  `trailer_url_yt` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `type` enum('movie','series') DEFAULT 'movie'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `movies`
--

INSERT INTO `movies` (`id`, `title`, `description`, `release_year`, `duration`, `language`, `country`, `age_rating`, `poster_url`, `thumbnail_url`, `trailer_url`, `video_url`, `trailer_url_yt`, `created_at`, `updated_at`, `type`) VALUES
(2, 'Minecraft Movie', '<p>A mysterious portal pulls four misfits into the Overworld, a bizarre, cubic wonderland that thrives on imagination. To get back home, they&#39;ll have to master the terrain while embarking on a magical quest with an unexpected crafter named Steve.</p>\r\n', 2025, 120, 'us', 'us', '18', 'poster3.jpg', 'thumbnail11.jpg', 'trailer1.mp4', 'movies1.mp4', '//www.youtube.com/embed/8B1EtVPBSMw', '2025-03-16 12:40:15', '2025-05-16 18:39:29', 'movie'),
(7, 'The Last Of Us', '<p><strong>&ldquo;The Last of Us&rdquo;</strong> is a gripping post-apocalyptic drama series based on the critically acclaimed video game developed by Naughty Dog. Set twenty years after a deadly fungal infection has decimated humanity and collapsed modern civilization, the story follows <strong>Joel</strong>, a hardened survivor, and <strong>Ellie</strong>, a teenage girl who may hold the key to a cure. Tasked with smuggling Ellie across a ravaged United States, Joel must confront not only the dangers of infected creatures and violent survivors, but also his own emotional trauma and moral boundaries.</p>\r\n', 2023, 1, 'us', 'us', '', 'poster2.jpg', 'thumbnail8.jpg', 'trailer1.mp4', 'movies1.mp4', 'https://www.youtube.com/embed/_zHPsmXCjB0', '2025-03-17 16:41:40', '2025-05-23 18:02:56', 'series'),
(8, 'Flow', '<p><strong>&quot;FLOW&quot;</strong> is a visually captivating animated short film that tells the poignant story of a solitary cat in a world that has been completely overtaken by water. Set in a hauntingly beautiful, post-apocalyptic landscape, the film explores themes of loneliness, trust, resilience, and the unspoken bonds between living creatures. Without using a single word of dialogue, <em>FLOW</em> manages to deliver an emotionally rich narrative through its expressive animation, environmental storytelling, and atmospheric sound design.</p>\r\n', 2025, 120, 'us', 'us', '', 'poster4.jpg', 'thumbnail14.jpg', 'trailer2.mp4', 'movies1.mp4', 'https://www.youtube.com/embed/B3V-9tiuQTo?si=Qvme0KPyk3I_PJCK', '2025-03-19 13:11:33', '2025-05-23 18:03:30', 'movie'),
(11, 'Thỏ Bảy Màu', '<p><strong>&ldquo;Thỏ Bảy M&agrave;u&rdquo; (The Rainbow Rabbit)</strong> is a popular Vietnamese animated web series that has captured the hearts of audiences with its unique humor, relatable characters, and vibrant animation style. The main character, Thỏ Bảy M&agrave;u, is a 5-year-old rainbow-colored rabbit who lives in a quirky, exaggerated world filled with sarcasm, irony, and surprising emotional depth. Despite having no friends, Thỏ is unapologetically confident, witty, and a little bit manipulative, often getting into humorous and awkward situations that reflect modern Vietnamese life and social issues.</p>\r\n', 2025, 30, 'VN', 'VietNam', '13', 'poster5.jpg', 'thumbnail33.jpg', 'null', 'movies1.mp4', 'https://www.youtube.com/embed/bPjWTlxUZuA', '2025-03-26 10:09:10', '2025-05-23 18:04:04', 'series'),
(38, 'Loki', '<p><strong>Loki</strong> is a Marvel Studios television series that follows the God of Mischief after the events of <em>Avengers: Endgame</em>. When Loki escapes with the Tesseract, he is captured by the Time Variance Authority (TVA), an organization that monitors the timeline. Forced to work with TVA agent Mobius, Loki confronts alternate versions of himself and uncovers a deeper conspiracy that threatens the multiverse. As he navigates chaos, identity, and destiny, Loki must decide who he truly is: villain, hero, or something entirely different. The series blends action, mystery, and character drama in a time-bending journey across realities.</p>\r\n', 2023, 30, 'US', 'America', '13', '682d8e0077263_images.jpg', '682d8e0077bf2_thumbnail23.jpg', '', 'movies1.mp4', 'https://www.youtube.com/embed/nW948Va-l10', '2025-05-21 08:25:36', '2025-05-23 18:04:32', 'series'),
(39, 'Squid game', '<p><strong>&ldquo;Squid Game&rdquo;</strong> is a South Korean survival drama series created by Hwang Dong-hyuk that quickly became a global phenomenon after its release on Netflix. The story centers around <strong>Seong Gi-hun</strong>, a down-on-his-luck man drowning in debt, who is invited to participate in a mysterious competition promising a massive cash prize. Alongside 455 other desperate players, Gi-hun agrees to take part, only to discover that the games are deadly versions of traditional Korean children&#39;s games.</p>\r\n', 2023, 120, 'KR', 'Korea', '', '682d9db6e75dd_postersquidgame.jpg', '682d9db6e7b07_thumbnailsquidgame.jpg', '', 'movies1.mp4', 'https://www.youtube.com/embed/Lb6v6AUFWrM?si=051ART0bp60cvlRx', '2025-05-21 09:32:38', '2025-05-23 18:04:45', 'series'),
(40, 'Inception', '<p><strong>&quot;Inception&quot;</strong> is a science fiction action-thriller directed by Christopher Nolan that explores the complex nature of dreams, reality, and the subconscious mind. The film follows <strong>Dom Cobb</strong> (played by Leonardo DiCaprio), a skilled thief who specializes in the rare and dangerous art of <strong>extraction</strong>&mdash;stealing valuable secrets from people&rsquo;s minds while they dream.</p>\r\n', 2010, 120, 'US', 'America', '', '682da0e29b3e9_posterinception.jpg', '682da0e29b917_thumbnail20.jpg', '', 'movies1.mp4', 'https://www.youtube.com/embed/LifqWf0BAOA?si=PGxrMidu6JNFGzT0', '2025-05-21 02:46:10', '2025-05-23 18:04:57', 'movie');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movie_genres`
--

CREATE TABLE `movie_genres` (
  `movie_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `movie_genres`
--

INSERT INTO `movie_genres` (`movie_id`, `genre_id`) VALUES
(2, 1),
(2, 3),
(7, 1),
(7, 2),
(7, 3),
(8, 1),
(8, 3),
(11, 2),
(38, 2),
(39, 2),
(40, 1),
(40, 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail_url` varchar(255) DEFAULT NULL,
  `dateupload` timestamp NOT NULL DEFAULT current_timestamp(),
  `source` varchar(255) DEFAULT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `news`
--

INSERT INTO `news` (`id`, `title`, `description`, `thumbnail_url`, `dateupload`, `source`, `link`) VALUES
(3, 'Thả Ga Xem Phim – Không Giới Hạn, Không Quảng Cáo, Chỉ 199.000₫/tháng', 'Bạn đang tìm kiếm gói cước phim hoàn hảo để “cày” mọi bộ phim yêu thích mà không lo quảng cáo làm gián đoạn? Hãy đến với MovieFreedom+ – giải pháp xem phim không giới hạn, hoàn toàn miễn phí quảng cáo, với kho nội dung đa dạng từ Hollywood, châu Á cho đến series Originals độc quyền chỉ có tại nền tảng của chúng tôi. Chỉ 199.000₫/tháng, bạn sẽ sở hữu ngay tài khoản truy cập không giới hạn trên đến 5 thiết bị cùng lúc: TV, máy tính, điện thoại và máy tính bảng.\r\n\r\nMovieFreedom+ liên tục cập nhật hơn 500 đầu phim mới mỗi tháng, từ bom tấn hành động, tình cảm lãng mạn, khoa học viễn tưởng tới phim tài liệu chân thật, mang đến trải nghiệm giải trí không ngừng nghỉ. Hệ thống đề xuất thông minh dựa trên thói quen xem của bạn sẽ gợi ý chính xác những siêu phẩm phù hợp, giúp bạn khám phá thêm vô vàn tác phẩm hay mà không mất công tìm kiếm.\r\n\r\nChất lượng hình ảnh lên tới 4K Ultra HD cùng âm thanh Dolby Atmos sống động sẽ đưa bạn vào không gian điện ảnh chân thực như đang ngồi giữa rạp chiếu. Tính năng tải phim xem offline hỗ trợ lưu về thiết bị, để bạn thoải mái tận hưởng ngay cả khi đang di chuyển, trên máy bay hay tàu hỏa mà không cần kết nối Internet.\r\n\r\nVới MovieFreedom+, bạn có thể tạo đến 4 hồ sơ cá nhân cho cả gia đình, mỗi thành viên đều có danh sách yêu thích riêng và lịch sử xem bảo mật. Đặc biệt, gói cước linh hoạt này còn đi kèm hỗ trợ khách hàng 24/7, sẵn sàng giải đáp mọi thắc mắc và hỗ trợ kỹ thuật ngay lập tức.\r\n\r\nNhanh tay đăng ký MovieFreedom+ hôm nay để tận hưởng ưu đãi miễn phí 7 ngày trải nghiệm, sau đó chỉ 199.000₫/tháng — giá “hạt dẻ” cho thế giới giải trí không giới hạn, không quảng cáo! Đừng bỏ lỡ cơ hội biến mỗi phút giây thư giãn của bạn thành hành trình khám phá những bộ phim tuyệt vời nhất\r\n', '682748cdb1dfe.png', '2025-05-16 14:16:45', 'Admin', 'https://www.example.com'),
(4, 'Xem Phim Trực Tuyến Mọi Lúc, Mọi Nơi – Trải Nghiệm Giải Trí Đỉnh Cao Ngay Tại Nhà!', '<p>Bạn đang t&igrave;m kiếm một trang web xem phim chất lượng cao với kho nội dung phong ph&uacute; v&agrave; tốc độ load cực nhanh? H&atilde;y đến với nền tảng xem phim trực tuyến của ch&uacute;ng t&ocirc;i &ndash; nơi hội tụ h&agrave;ng ng&agrave;n bộ phim bom tấn, series truyền h&igrave;nh hấp dẫn v&agrave; những nội dung giải tr&iacute; mới nhất, được cập nhật li&ecirc;n tục mỗi ng&agrave;y.</p>\r\n\r\n<p>Giao diện th&acirc;n thiện, dễ sử dụng v&agrave; tối ưu tr&ecirc;n mọi thiết bị từ m&aacute;y t&iacute;nh, điện thoại đến smart TV, gi&uacute;p bạn dễ d&agrave;ng truy cập v&agrave; thưởng thức c&aacute;c bộ phim y&ecirc;u th&iacute;ch ở bất cứ đ&acirc;u. D&ugrave; bạn m&ecirc; phim h&agrave;nh động, l&atilde;ng mạn, h&agrave;i hước hay hoạt h&igrave;nh, ch&uacute;ng t&ocirc;i đều c&oacute; những lựa chọn ph&ugrave; hợp d&agrave;nh cho bạn.</p>\r\n\r\n<p>Chất lượng h&igrave;nh ảnh sắc n&eacute;t chuẩn HD v&agrave; &acirc;m thanh sống động mang đến cảm gi&aacute;c như đang ở rạp chiếu phim. Kh&ocirc;ng chỉ vậy, bạn c&ograve;n c&oacute; thể lưu phim y&ecirc;u th&iacute;ch, tạo danh s&aacute;ch c&aacute; nh&acirc;n v&agrave; nhận gợi &yacute; th&ocirc;ng minh theo sở th&iacute;ch.</p>\r\n\r\n<p>Đừng bỏ lỡ trải nghiệm giải tr&iacute; tuyệt vời &ndash; h&atilde;y truy cập ngay trang web của ch&uacute;ng t&ocirc;i v&agrave; nhấn n&uacute;t <strong>XEM NGAY</strong> để kh&aacute;m ph&aacute; thế giới điện ảnh kh&ocirc;ng giới hạn!</p>\r\n', '682779bcae34a.png', '2025-05-16 17:45:32', 'Admin', 'https://www.example.com'),
(5, 'Xem phim thả ga với chất lượng cao – Trải nghiệm đỉnh cao ngay tại nhà!', '<p>Bạn l&agrave; người đam m&ecirc; điện ảnh? Bạn muốn thưởng thức những bộ phim bom tấn, t&igrave;nh cảm hay h&agrave;nh động gay cấn với chất lượng tuyệt vời nhất? Đừng bỏ lỡ cơ hội <strong>xem phim thả ga với chất lượng cao</strong> &ndash; nơi mang đến cho bạn trải nghiệm giải tr&iacute; sống động v&agrave; ch&acirc;n thực như đang ngồi tại rạp chiếu phim!</p>\r\n\r\n<p>Với <strong>h&igrave;nh ảnh sắc n&eacute;t chuẩn HD, Full HD, thậm ch&iacute; 4K</strong>, từng khung h&igrave;nh trở n&ecirc;n sống động, chi tiết đến từng chuyển động nhỏ. D&ugrave; l&agrave; những cảnh quay h&ugrave;ng vĩ thi&ecirc;n nhi&ecirc;n hay những pha h&agrave;nh động nghẹt thở, tất cả đều hiện l&ecirc;n r&otilde; n&eacute;t, rực rỡ v&agrave; ch&acirc;n thực đến bất ngờ.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><img alt=\"\" src=\"/ckfinder/userfiles/images/news/detailnew.jpg\" style=\"height:100%; width:100%\" /></p>\r\n\r\n<p>Kh&ocirc;ng chỉ dừng lại ở h&igrave;nh ảnh, <strong>&acirc;m thanh sống động chuẩn Dolby hoặc &acirc;m thanh v&ograve;m</strong> sẽ khiến bạn ch&igrave;m đắm trong thế giới phim ảnh. Tiếng bước ch&acirc;n, lời thoại th&igrave; thầm hay &acirc;m nhạc nền vang dội &ndash; tất cả đều được truyền tải r&otilde; r&agrave;ng, ch&acirc;n thật, gi&uacute;p bạn cảm nhận trọn vẹn từng cảm x&uacute;c trong phim.</p>\r\n\r\n<p>Hơn thế nữa, kho phim đa dạng từ điện ảnh Hollywood, ch&acirc;u &Aacute; đến phim Việt, c&ugrave;ng nhiều thể loại từ h&agrave;nh động, t&acirc;m l&yacute;, h&agrave;i hước đến kinh dị, hoạt h&igrave;nh, lu&ocirc;n được cập nhật li&ecirc;n tục, đảm bảo phục vụ mọi gu thưởng thức.</p>\r\n\r\n<p><strong>Xem phim thả ga, kh&ocirc;ng lo giật lag</strong>, kh&ocirc;ng quảng c&aacute;o phiền phức &ndash; chỉ cần một chiếc smart TV, laptop hoặc điện thoại kết nối mạng l&agrave; bạn đ&atilde; c&oacute; cả rạp phim thu nhỏ trong tay!</p>\r\n\r\n<p>H&atilde;y tận hưởng những giờ ph&uacute;t giải tr&iacute; tuyệt vời nhất &ndash; chọn xem phim chất lượng cao, chọn cảm x&uacute;c trọn vẹn!</p>\r\n', '68294c03b52ee.jpg', '2025-05-18 02:54:59', '', ''),
(6, '\'Lật mặt 8\' - hình ảnh bắt mắt, kịch bản an toàn', '<p>T&aacute;c phẩm của L&yacute; Hải g&acirc;y ch&uacute; &yacute; từ năm ngo&aacute;i, sau khi&nbsp;<em>Lật mặt 7</em>&nbsp;thu về 482 tỷ đồng. Ngo&agrave;i d&agrave;n diễn vi&ecirc;n kỳ cựu như nghệ sĩ Kim Phương, Long Đẹp Trai, Tuyết Thu, Hữu Ch&acirc;u, phim quy tụ nhiều gương mặt gen Z: Đo&agrave;n Thế Vinh, L&acirc;m Bảo Ngọc, T&iacute;n Nguyễn.</p>\r\n\r\n<p>Nếu&nbsp;<em><a href=\"https://vnexpress.net/ly-hai-me-toi-vuot-ngheo-nuoi-chin-nguoi-con-4739529.html\">Lật mặt 7: Một điều ước</a></em>&nbsp;l&agrave; c&acirc;u chuyện b&aacute;o hiếu của những người con trưởng th&agrave;nh,&nbsp;<em>V&ograve;ng tay nắng</em>&nbsp;c&oacute; g&oacute;c tiếp cận giới trẻ hơn. Theo đuổi thể loại &quot;coming of age&quot; (tuổi mới lớn), phim xoay quanh gia đ&igrave;nh T&acirc;m - nam sinh 17 tuổi sống ở qu&ecirc; ngh&egrave;o miền Trung. Giỏi s&aacute;ng t&aacute;c v&agrave; nhảy, anh c&ugrave;ng bạn b&egrave; ở qu&ecirc; th&agrave;nh lập nh&oacute;m nhạc The Light, đăng k&yacute; tham gia&nbsp;<em>Hi Idols</em>&nbsp;- cuộc thi t&igrave;m kiếm t&agrave;i năng ở TP HCM. Vượt v&ograve;ng loại, nh&oacute;m được chọn biểu diễn ở s&acirc;n khấu lớn. T&acirc;m ấp ủ ước mơ trở th&agrave;nh thần tượng &acirc;m nhạc.</p>\r\n\r\n<p>D&ugrave; vậy, dự định của T&acirc;m nhanh ch&oacute;ng bị cha - &ocirc;ng Phước - dập tắt. &Ocirc;ng thấm nỗi vất vả của nghề t&agrave;i xế, cho rằng học h&agrave;nh l&agrave; con đường duy nhất tho&aacute;t ngh&egrave;o. Cao tr&agrave;o m&acirc;u thuẫn l&agrave; khi &ocirc;ng Phước bắt con từ bỏ sở th&iacute;ch để thi đỗ Đại học B&aacute;ch Khoa. C&atilde;i lời cha, T&acirc;m v&agrave; nh&oacute;m bạn vẫn &acirc;m thầm tập nhảy, chờ cơ hội tỏa s&aacute;ng.</p>\r\n\r\n<p>L&yacute; Hải tiếp tục ph&aacute;t huy thế mạnh ở phần h&igrave;nh ảnh. So với c&aacute;c phần trước, bối cảnh&nbsp;<em>Lật mặt 8</em>&nbsp;kh&ocirc;ng đa dạng bằng, đa số thời lượng diễn ra tại v&ugrave;ng qu&ecirc; B&igrave;nh Thuận. Do đ&oacute;, đạo diễn 56 tuổi tập trung v&agrave;o kh&acirc;u tiền kỳ, chẳng hạn x&acirc;y một ng&ocirc;i nh&agrave; ven s&ocirc;ng l&agrave;m kh&ocirc;ng gian sống cho gia đ&igrave;nh &ocirc;ng T&acirc;m. Ph&acirc;n đoạn người d&acirc;n di tản trong thời chiến được quay c&ocirc;ng phu, flycam bao qu&aacute;t khung cảnh rừng dừa bị bom đạn thi&ecirc;u rụi.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><img alt=\"\" src=\"/ckfinder/userfiles/images/1745491794_windows-10-windows-10-anniversary-logo-hd-wallpaper-preview.jpg\" style=\"height:100%; width:100%\" /></p>\r\n', '682b42b29e03d.webp', '2025-05-19 14:39:46', 'VnExpress', 'https://vnexpress.net/giai-tri/phim/thu-vien-phim/lat-mat-8-vong-tay-nang-804');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `profiles`
--

CREATE TABLE `profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `profile_name` varchar(50) NOT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `age_restriction` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `profile_name`, `avatar_url`, `age_restriction`) VALUES
(7, 26, 'caothongthai', 'uploads/avatar/1747721090_images.png', NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `profile_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `rating` float NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `movie_id`, `profile_id`, `content`, `rating`, `created_at`) VALUES
(33, 2, 7, 'This movie is amazing!', 5, '2025-05-21 13:32:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `updated_at`) VALUES
(26, 'caothongthai', '52300254@student.tdtu.edu.vn', '$2y$10$Wa2cJD8uZC0aUueHjyZvN.SdXKNQ/xYm8gOoEtPM5R2/dJaPcW/yq', '2025-05-20 03:34:01', '2025-05-21 09:59:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `watch_history`
--

CREATE TABLE `watch_history` (
  `id` int(11) NOT NULL,
  `profile_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `last_watched` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Đang đổ dữ liệu cho bảng `watch_history`
--

INSERT INTO `watch_history` (`id`, `profile_id`, `movie_id`, `last_watched`) VALUES
(442, 7, 7, '2025-05-20 05:59:37'),
(443, 7, 7, '2025-05-20 06:03:15'),
(444, 7, 7, '2025-05-20 06:04:00'),
(446, 7, 7, '2025-05-20 06:25:19'),
(447, 7, 11, '2025-05-20 06:25:34'),
(448, 7, 39, '2025-05-21 09:56:39'),
(491, 7, 2, '2025-05-21 11:59:46'),
(492, 7, 2, '2025-05-21 12:00:00'),
(493, 7, 2, '2025-05-21 12:22:46'),
(494, 7, 2, '2025-05-21 12:23:20'),
(495, 7, 2, '2025-05-21 12:24:50'),
(517, 7, 2, '2025-05-21 12:55:05'),
(518, 7, 2, '2025-05-21 13:08:56'),
(519, 7, 2, '2025-05-21 13:09:42'),
(520, 7, 2, '2025-05-21 13:09:56'),
(521, 7, 2, '2025-05-21 13:15:40'),
(522, 7, 2, '2025-05-21 13:20:44'),
(523, 7, 2, '2025-05-21 13:21:10'),
(524, 7, 2, '2025-05-21 13:21:53'),
(525, 7, 2, '2025-05-21 13:22:33'),
(526, 7, 2, '2025-05-21 13:23:33'),
(527, 7, 2, '2025-05-21 13:23:36'),
(528, 7, 2, '2025-05-21 13:23:52'),
(529, 7, 2, '2025-05-21 13:24:24'),
(530, 7, 2, '2025-05-21 13:25:26'),
(531, 7, 2, '2025-05-21 13:28:03'),
(532, 7, 2, '2025-05-21 13:32:21'),
(533, 7, 2, '2025-05-21 13:32:55'),
(534, 7, 2, '2025-05-21 13:43:28'),
(535, 7, 2, '2025-05-21 14:04:14'),
(536, 7, 11, '2025-05-21 18:15:07'),
(537, 7, 11, '2025-05-22 09:33:09'),
(538, 7, 2, '2025-05-23 03:37:43'),
(539, 7, 11, '2025-05-23 03:37:58'),
(540, 7, 11, '2025-05-23 03:39:29'),
(541, 7, 11, '2025-05-23 12:38:21'),
(542, 7, 11, '2025-05-23 17:52:04'),
(543, 7, 7, '2025-05-23 18:05:50'),
(544, 7, 8, '2025-05-23 18:12:30'),
(545, 7, 38, '2025-05-23 18:12:57'),
(546, 7, 11, '2025-05-23 18:29:18'),
(547, 7, 39, '2025-05-24 02:45:00'),
(548, 7, 38, '2025-05-24 10:40:51');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `broadcast`
--
ALTER TABLE `broadcast`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `movie_id` (`movie_id`);

--
-- Chỉ mục cho bảng `episodes`
--
ALTER TABLE `episodes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Chỉ mục cho bảng `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`movie_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Chỉ mục cho bảng `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `Unique_profiles_userid` (`user_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `profile_id` (`profile_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `unique_users_username` (`username`);

--
-- Chỉ mục cho bảng `watch_history`
--
ALTER TABLE `watch_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profile_id` (`profile_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `about`
--
ALTER TABLE `about`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `broadcast`
--
ALTER TABLE `broadcast`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT cho bảng `episodes`
--
ALTER TABLE `episodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT cho bảng `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `watch_history`
--
ALTER TABLE `watch_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=549;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `broadcast`
--
ALTER TABLE `broadcast`
  ADD CONSTRAINT `FK_broadcast_movies` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`);

--
-- Các ràng buộc cho bảng `episodes`
--
ALTER TABLE `episodes`
  ADD CONSTRAINT `episodes_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `movie_genres_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `watch_history`
--
ALTER TABLE `watch_history`
  ADD CONSTRAINT `watch_history_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watch_history_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
