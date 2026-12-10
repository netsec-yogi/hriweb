<?php 
	try
  {
    $s = get_designation_alumni_visitors();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }