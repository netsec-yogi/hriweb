<?php 
	try
  {
    $s = get_all_discipline();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include '../error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $disciplines[] = array('discipline_id' => $row['discipline_id'], 'discipline_name' => $row['discipline_name']);
  }