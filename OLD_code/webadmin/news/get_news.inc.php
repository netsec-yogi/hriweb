<?php 
	//build the list of news
	try 
	{
		$s = get_news_awards();
	}
	catch (PDOException $e)
    {
      $error = 'Error fetching list of news items.';
      include 'error.html.php';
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
        'news_date' => $row['news_date'],
        'news_reg_date' => $row['news_reg_date'], 
        'current_archive' => $row['current_archive'],
        'awards_other' => $row['awards_other'],
        'last_updated' => $row['last_updated']);
    }
