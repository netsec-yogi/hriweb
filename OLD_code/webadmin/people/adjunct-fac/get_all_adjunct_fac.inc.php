<?php 
	//fetch the list of all adjuct faculty (past & current)
	try
  {
    $s = get_all_adjunct_fac();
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
      'id'             => $row['id'], 
      'name'           => $row['name'], 
      'dept'           => $row['dept'],
      'current_status' => $row['current_status'],
      'mem_status'     => $row['mem_status']);
  }

  $msg;
  include 'people.html.php'; 