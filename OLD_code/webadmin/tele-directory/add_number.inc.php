<?php 
	
  // insert new telephone number (HRI Direct/Common Services)
  try 
  {
    $created_by = html($_SESSION['email']);
    
    $s = insert_common_service($common_service, $telephone, $created_by); 
  }
  catch (PDOException $e) 
  {
    $error = 'Error adding a new entry. ' .  $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  