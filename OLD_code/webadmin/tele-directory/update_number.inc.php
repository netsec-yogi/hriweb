<?php 

	// update common_services
	try 
  {
  
    $updated_by = $_SESSION['email'];

    $s = update_common_service($id, $common_service, $telephone, $updated_by);

    $msg = 'Selected entry is updated successfully!';
  }
  catch (PDOException $e) 
  {
    $error = 'Error updating the desired telephone number.';
    include $path . '_includes/error.html.php';
    exit();
  }

