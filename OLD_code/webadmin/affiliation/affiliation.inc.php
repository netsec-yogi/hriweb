<?php 
	try
  {
    $s = get_affiliations();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $affiliaions[] = array(
      'aff_id' => $row['aff_id'], 
      'affiliation_name' => $row['affiliation_name']);
  }