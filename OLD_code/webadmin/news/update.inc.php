<?php 
	//update
	try
    {
      $sql = 'UPDATE news SET 
          news_title      = :news_title, 
          news_content    = :news_content, 
          news_content2   = :news_content2, 
          url             = :url, 
          news_date       = :news_date, 
          current_archive = :current_archive,
          awards_other    = :awards_other,
          last_updated    = NOW()
          WHERE news_id = :news_id';
      $s = $pdo->prepare($sql); 

      $s->bindValue(':news_id', $news_id);
      $s->bindValue(':news_title', $news_title);
      $s->bindValue(':news_content', $news_content);
      $s->bindValue(':news_content2', $news_content2);
      $s->bindValue(':url', $url);
      $s->bindValue(':news_date', $news_date);
      // $s->bindValue(':current_archive', $_POST['current_archive']);
      if (isset($_POST['current_archive'])) 
        { 
          $s->bindValue(':current_archive', 'current'); 
        } else { 
          $s->bindValue(':current_archive', 'archive');
        }
      $s->bindValue(':awards_other', $awards_other);
      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error updating submitted news item.';
      include 'error.html.php';
      exit();
    }