<?php 

if (isset($_GET['id']) && $_GET['id'] != '') {
    
    $news_id = (int)$_GET['id'];
    
    $query  = "SELECT * FROM news";
    $query .= " WHERE id=" . $news_id . " LIMIT 1";
    $result = @mysqli_query($MySQL, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = @mysqli_fetch_array($result);
        
        if (!empty($row['picture']) && file_exists("news/" . $row['picture'])) {
            $image_url = "news/" . $row['picture'];
        } else {
            $image_url = "news/news-1.jpg";
        }
        
        $formatted_date = date('d.m.Y.', strtotime($row['date']));
        

        print '
        <h2>' . htmlspecialchars($row['title'], ENT_QUOTES) . '</h2>
        <div class="news">
            <img src="' . $image_url . '" alt="' . htmlspecialchars($row['title'], ENT_QUOTES) . '" title="' . htmlspecialchars($row['title'], ENT_QUOTES) . '" style="max-width:100%; height:auto; margin-bottom:20px;">
            <p style="font-size: 13px; color: #888;"><time datetime="' . $row['date'] . '">Objavljeno: ' . $formatted_date . '</time></p>
            <div class="news-content" style="font-size: 16px; line-height: 1.6; margin-top: 20px;">
                ' . nl2br(htmlspecialchars($row['description'], ENT_QUOTES)) . '
            </div>
            <hr style="margin-top:30px;">
        </div>
        <p><a href="index.php?menu=' . $menu . '">&lt;&lt; Natrag na sve vijesti</a></p>';
    } else {
        print '<p>Tražena vijest ne postoji.</p>';
    }

} 

else {
    print '
    <h1>NEWS</h1>
    <div class="news">';


    $query  = "SELECT * FROM news";
    $query .= " WHERE archive='N'";
    $query .= " ORDER BY date DESC";

    $result = @mysqli_query($MySQL, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        
        while($row = mysqli_fetch_array($result)) {
            
            $id          = $row['id'];
            $title       = htmlspecialchars($row['title'], ENT_QUOTES);
            $description = htmlspecialchars($row['description'], ENT_QUOTES);
            $date        = $row['date'];
            

            if (!empty($row['picture']) && file_exists("news/" . $row['picture'])) {
                $image_url = "news/" . $row['picture'];
            } else {
                $image_url = "news/news-1.jpg";
            }
            

            $link = "index.php?menu=" . $menu . "&amp;id=" . $id;
            
            $formatted_date = date('d.m.Y.', strtotime($date));
            

            $short_desc = $description;
            if(strlen($short_desc) > 160) {
                $short_desc = substr(strip_tags($short_desc), 0, 160) . '...';
            }
            
            print '
            <div class="container">
                <a href="' . $link . '">
                    <img src="' . $image_url . '" alt="' . $title . '" title="' . $title . '">
                    <div class="middle"></div>
                </a>
            </div>
            <h2><a href="' . $link . '">' . $title . '</a></h2>
            <p>' . $short_desc . '</p>
            <p><time datetime="' . $date . '">' . $formatted_date . '</time></p>
            <hr>';
        }

    } else {
        print '<p style="text-align:center; color:#666; padding:30px;">Trenutno nema novih objavljenih vijesti.</p>';
    }

    print '</div>';
}
?>