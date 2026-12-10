<?php 
  date_default_timezone_set('Asia/Kolkata');
	//fetech the talk
	try 
  {
    $id = $_POST['id'];
    // $talk_category_id = 3;
    $s = get_common_service($id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching data.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();
  
  $id = $row['id'];
  $common_service = $row['common_service'];
  $telephone = $row['telephone'];
  

