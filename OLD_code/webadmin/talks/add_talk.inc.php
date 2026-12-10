<?php 
	
  try 
  {
    $talk_date = $day;
    $s = insert_talks($id, $talk_title, $talk_title_hi, $talk_date, $talk_time, $tentative_period); 
  }
  catch (PDOException $e) 
  {
    $error = 'Error adding a new talk. ' .  $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
