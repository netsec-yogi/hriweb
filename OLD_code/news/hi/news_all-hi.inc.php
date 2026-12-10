<?php 

  //connect to the database
  include '/usr/src/_includes/db.inc.php';
  //display

  try 
  {
  	$sql = "SELECT news_title_hi, news_content_hi, news_content2_hi, 
  						url, news_date 
  					FROM news 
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
  	$news[] = array(
  		'news_title' => $row['news_title_hi'], 
  		'news_content' => $row['news_content_hi'], 
  		'news_content2' => $row['news_content2_hi'], 
  		'url' => $row['url'], 
  		'news_date' => $row['news_date']);
  } 

  include $path . 'news/news_all.html.php';

?>
