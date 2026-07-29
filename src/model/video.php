<?php
    require_once "pdo.php";


    // Lấy các thông tin phim mới sắp ra mắt
    function get_video_up($lim){
        $sql = "SELECT m.*
        FROM movies m
        JOIN movie_genres mg ON m.id = mg.movie_id
        JOIN genres g ON mg.genre_id = g.id
        WHERE g.name = 'upcoming';
        GROUP BY m.id DESC limit ".$lim;
        return pdo_query($sql);
    }


    // Lấy thông tin phim có thời lượng xem cao nhất
    function get_video_trend($lim){
        $sql = "SELECT m.*
        FROM movies m
        JOIN watch_history wh ON m.id = wh.movie_id
        WHERE wh.last_watched  >= NOW() - INTERVAL 30 DAY
        GROUP BY m.id
        ORDER BY m.id DESC
        LIMIT ".$lim;
        return pdo_query($sql);
        
    }



    // Lấy tất cả các danh mục thể loại
    function get_category_all(){
        $sql = "SELECT * FROM genres";
        return pdo_query($sql);
    }


    // Lấy danh sách phim 
    function get_video_ctg($lim, $id){
        $sql = "SELECT m.*
        FROM movies AS m
        JOIN movie_genres AS mg ON m.id = mg.movie_id
        WHERE mg.genre_id = ".$id." ORDER BY created_at DESC";
        if($lim != 0){
            $sql .= " limit ".$lim;
        }
        return pdo_query($sql);
    }

    // Lấy danh sách phim (Nếu có keyword sẽ tiến hành lọc nội dung, tìm kiếm theo từ khóa)
    function get_video($keyword, $lim, $id){
        $sql = "SELECT DISTINCT m.*
        FROM movies AS m
        JOIN movie_genres AS mg ON m.id = mg.movie_id";
        if($id > 0){
            $sql .= " WHERE mg.genre_id =".$id;
            // $sql .= " limit ".$lim;
        }
        if($keyword!= ''){
            $sql .= " AND m.title like  '%".$keyword."%'";
        }
        if($lim != 0){
            $sql .= " limit ".$lim;
        }
        $sql .= " ORDER BY m.created_at DESC";
        return pdo_query($sql);       
    }


    // Lấy thông tin của một phim theo id
    function get_video_byid($id){
        $sql = "SELECT *
        FROM movies where id = ".$id." LIMIT 1;";
        return pdo_query($sql);
    }



    function get_stream_byid($id, $num_ep, $season){
        $isSeries = "SELECT type FROM movies where id =".$id;
        if($isSeries == 'series'){
            if($num_ep == 0 || $season == 0){
                $sql  = "SELECT * FROM episodes
                WHERE movie_id=".$id."AND episode_number >= 1 AND season_number >= 1
                ORDER BY season_number ASC, episode_number ASC
                LIMIT 1;";
            }
            else{
                $sql  = "SELECT * FROM episodes
                WHERE movie_id=".$id."AND episode_number = ".$num_ep." AND season_number =".$season."LIMIT 1;";
            }
        }
        else{
            $sql = "SELECT *
            FROM movies where id = ".$id;
            
        }
        return pdo_query($sql);
    }


    // Lấy danh sách tập phim theo mùa của một nội dung phim
    function get_ep_ctg_byid($id, $season){

        $sql = "SELECT DISTINCT * FROM episodes where movie_id =".$id." AND season_number = ".$season." ORDER BY episode_number ASC";
        
        return pdo_query($sql);
    }


    // Lấy các danh mục mùa của bộ phim/series
    function get_season_byid($id){
        $sql = "SELECT DISTINCT season_number FROM episodes where movie_id = ".$id." ORDER BY season_number ASC";
        return pdo_query($sql);
    }


    // Lấy phim thuộc thể loại series/phim bộ
    function get_video_byep($id, $season, $episode){
        $sql = "SELECT video_url FROM episodes where movie_id = ".$id." AND season_number = ".$season." AND episode_number = ".$episode." LIMIT 1";
        return pdo_query($sql);
    }


    // Lấy danh sách nội dung phim khác phù hợp với nội dung phim hiện tại
    function get_ctg_relate($id){
        $sql = "
                SELECT DISTINCT m.*
                FROM movies m
                JOIN movie_genres mg ON m.id = mg.movie_id
                WHERE 
        
                    (m.title LIKE CONCAT('%', (SELECT title FROM movies WHERE id = ".$id."), '%') 
            
                    OR mg.genre_id IN (SELECT genre_id FROM movie_genres WHERE movie_id = ".$id."))
                
                    AND m.id <> ".$id." AND mg.movie_id <> ".$id."
                LIMIT 20;


        ";
        

        return pdo_query($sql);
    }

    // Đăng tải bình luận cho phim
    function send_comment($idphim, $idpro, $comment, $rate){
        $sql = "INSERT INTO reviews (movie_id, profile_id, content, rating) VALUES
        (?, ?, ?, ?)";
        pdo_execute($sql, $idphim, $idpro, $comment, $rate);
    }

    // Lấy danh sách bình luận của phim
    function get_comment($idphim){
        $sql = "SELECT r.id, r.movie_id, r.created_at, r.content, r.rating, r.profile_id, p.user_id, p.profile_name, p.avatar_url FROM reviews r JOIN profiles p ON p.id = r.profile_id WHERE r.movie_id = ".$idphim." ORDER BY created_at DESC";
        return pdo_query($sql);
    }

    function del_comment($idcomment){
        $sql = "DELETE FROM reviews where id = ?";
        return pdo_execute($sql, $idcomment);
    }
    // Tính ra số điểm đánh giá trung bình cho một bộ phim
    function get_AVGrating($idphim){
        $sql = "SELECT ROUND(AVG(rating), 1) AS avgrate FROM reviews WHERE movie_id = ".$idphim;
        return pdo_query($sql);
    }


    // Lấy các phim trong danh sách quảng cáo
    function get_broadcast(){
        $sql = "SELECT m.*
        FROM movies m
        JOIN broadcast b ON m.id = b.movie_id";
        return pdo_query($sql);
    }



    
?>


