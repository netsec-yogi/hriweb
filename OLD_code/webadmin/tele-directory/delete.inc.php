<?php 
	
  $id = html(trim($_POST['id']));
  try 
  {
    $s = delete_common_service($id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error deleting selected entry.' ;
    include $path .'_includes/error.html.php';
    exit();
  }

  