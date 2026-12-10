<?php 
  try
  {
    $sql = 'UPDATE news SET 
        news_title_hi      = :news_title_hi, 
        news_content_hi    = :news_content_hi, 
        news_content2_hi   = :news_content2_hi, 
        url_hi             = :url_hi, 
        last_updated       = NOW() 
        WHERE news_id = :news_id';
    $s = $pdo->prepare($sql); 

    $s->bindValue(':news_id', $news_id);
    $s->bindValue(':news_title_hi', $news_title_hi);
    $s->bindValue(':news_content_hi', $news_content_hi);
    $s->bindValue(':news_content2_hi', $news_content2_hi);
    $s->bindValue(':url_hi', $url_hi);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error updating submitted news item.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
