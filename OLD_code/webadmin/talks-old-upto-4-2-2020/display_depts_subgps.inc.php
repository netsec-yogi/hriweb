<?php 
	//build the list of departments
	try
  {
    $s = get_discipline();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of disciplines/departments.';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $depts[] = array(
      'discipline_id' => $row['discipline_id'], 
      'discipline_name' => $row['discipline_name'],
      'selected' => FALSE);
  }

  try
  {
    $s = get_subgps();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of subgroups.';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $subgps[] = array(
      'subgp_id' => $row['id'], 
      'subgp_name' => $row['subgp_name'],
      'selected' => FALSE);
  }