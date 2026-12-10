<?php 
	//build the list of academic members of HRI
  try 
  {
    $s = get_academic_members(); 
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching list of authors from HRI.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row) 
  {
    $names[] = array(
      'id' => $row['id'], 
      'author_hri' => $row['author_hri'], 
      'selected' => FALSE);
  }

  // Build the list of disciplines/departments
  try
  {
    $s = get_discipline();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of disciplines/departments.';
    include 'error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $depts[] = array(
      'discipline_id' => $row['discipline_id'], 
      'discipline_name' => $row['discipline_name'],
      'selected' => FALSE);
  }