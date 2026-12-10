<?php 
  //fetch thelist of past members including alumni
  try
  {
    $s = get_all_past_members();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $members[] = array(
      'id' => $row['id'], 
      'first_name' => $row['first_name'], 
      'middle_name' => $row['middle_name'], 
      'last_name' => $row['last_name'], 
      'mem_status' => $row['mem_status']);
  }

  $msg;
  include 'people.html.php'; 
