<?php  
	//fetch news item to edit
	try 
	{
		$news_id = $_POST['news_id'];
		$s = edit_news_awards($news_id) ;
	}
	catch (PDOException $e)
  {
    $error = 'Error fetching news item to edit.';
    include $path . '_includes/error.html.php';
    exit();
  }
  
  $row = $s->fetch();

  $news_title = $row['news_title'];
  $news_content = $row['news_content'];
  $news_content2 = $row['news_content2'];
  $url = $row['url'];
  $news_date = $row['news_date'];
  $current_archive = $row['current_archive'];
  $news_id = $row['news_id']; 
  $awards_other = $row['awards_other'];
  $last_updated = $row['last_updated'];