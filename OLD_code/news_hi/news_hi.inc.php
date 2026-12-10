<?php 

 $path = getcwd() . '/../';

  include_once '/usr/src/_includes/magicquotes.inc.php';
  //connect to the database
  include '/usr/src/_includes/db.inc.php';
  //display

  try 
  {
  	
    $sql = "SELECT news_title_hi, news_content_hi, news_content2_hi, 
      				url, url_hi, news_date 
      				FROM news WHERE current_archive='current' 
              ORDER BY news_date DESC"; 
    $result = $pdo->query($sql); 
  } 
  
  catch (PDOException $e)
  {
   	$error = 'Error fetching news items: ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
  } 
  foreach ($result as $row) 
  {
    $news_hi[] = array(
      'news_title_hi' => $row['news_title_hi'], 
      'news_content_hi' => $row['news_content_hi'], 
      'news_content2_hi' => $row['news_content2_hi'], 
      'url' => $row['url'], 
      'url_hi' => $row['url_hi'], 
      'news_date' => $row['news_date']);
  } 

  include $path . 'news_hi/news_hi.html.php';
  

?>
