<?php 
	try
  {
    $s = get_designation_parent();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching parent designations from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $designations_parent[] = array(
      'parent_id' => $row['parent_id'], 
      'parent_name' => $row['parent_name'],
      'selected' => FALSE);
  }