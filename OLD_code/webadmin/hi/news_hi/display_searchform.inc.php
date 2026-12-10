<?php 
	try
  {
    $s = get_news_awards();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching news from database (for search)!';
    include $path . '_includes/error.html.php';
    exit();
  }
  
	foreach ($s as $row)
  {
    $news[] = array(
        'news_id' => $row['news_id'], 
        'news_title' => $row['news_title'],
        'news_content' => $row['news_content'],
        'news_content2' => $row['news_content2'],
        'url' => $row['url'],
        'news_title_hi' => $row['news_title_hi'], 
        'news_content_hi' => $row['news_content_hi'],
        'news_content2_hi' => $row['news_content2_hi'],
        'url_hi' => $row['url_hi'], 
        'news_date' => $row['news_date'], 
        'news_reg_date' => $row['news_reg_date'], 
        'current_archive' => $row['current_archive'], 
        'awards_other' => $row['awards_other'], 
        'last_updated' => $row['last_updated']);
  } 
