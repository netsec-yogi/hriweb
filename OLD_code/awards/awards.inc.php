<?php 
  //connect to the database
  include '/usr/src/_includes/db.inc.php';
  //display

  try 
  {
  	$sql = "SELECT news_title, news_content, news_content2, 
  						url, news_date 
  					FROM news WHERE 
            awards_other = 'awards' OR awards_other='both' 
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
  		'news_title' => $row['news_title'], 
  		'news_content' => $row['news_content'], 
  		'news_content2' => $row['news_content2'], 
  		'url' => $row['url'], 
  		'news_date' => $row['news_date']);
  } 

  include 'awards.html.php';

?>
