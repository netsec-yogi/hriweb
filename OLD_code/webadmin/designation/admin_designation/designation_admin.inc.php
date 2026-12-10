<?php 
	try
  {
    $s = get_admin_designation();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include '../error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $designations[] = array(
      'designation_id' => $row['designation_id'], 
      'designation_name' => $row['designation_name'],
      'designation_rank' => $row['designation_rank']);
  }

  include 'designation.html.php';