<?php  
	// update talks table
	try 
  {
    $id = $_POST['id'];
    $talk_title = $_POST['talk_title'];
    $talk_date = $day;
    $tentative_year = $_POST['tentative_year'];

    $s = update_talk($id, $talk_title, $talk_title_hi, $day, $talk_time, $tentative_year);
  }
  catch (PDOException $e) 
  {
    $error = 'Error updating talks table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
