<?php 
  try
  {
    $s = get_designation(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $designations[] = array(
      'designation_id' => $row['designation_id'], 
      'designation_name' => $row['designation_name'], 
      'designation_name_hi' => $row['designation_name_hi']);
  }
