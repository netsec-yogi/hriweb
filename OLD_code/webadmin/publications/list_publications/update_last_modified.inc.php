<?php
	//update last_updated in publications table
  try 
  {
    $s = pub_last_updated($publication_id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error updating the last modified time.';
    include $path . '_includes/error.html.php';
    exit();
  }