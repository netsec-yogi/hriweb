<?php 

  //connect to the database
  include '/usr/src/_includes/db.inc.php'; 
  //display
  $section_title = 'Adjunct Faculty: Mathematics';

  try 
  {
    $discipline = 'Mathematics';
    $s = get_adjunct_fac($discipline);
  } 
  catch (PDOException $e) 
  {
    $error = 'Error fetching adjunct fac in math: ' . $e->getMessage();
  	include $path . '_includes/error.html.php';
  	exit();
  } 

  if ($s->rowCount() > 0) 
  {
    foreach ($s as $row) 
    {
      $names[] = array(
      'name' => $row['name'],
      'fullname' => $row['fullname'],
      'lname' => $row['lname'],        
      'research_area' => $row['research_area'],
      'interest_area' => $row['interest_area'],
      'desig' => $row['desig'], 
      'dept' => $row['dept'],
      'subgp' => $row['subgp'],
      'email' => $row['email'], 
      'aff' => $row['aff'],
      'aff_place' => $row['aff_place'],
      'url' => $row['url'],
      'status_updated' => $row['status_updated'],
      'people_updated' => $row['people_updated']);
    }

    include $path . 'people/template/people_adjunct_responsive.html.php';
  }
  else 
  {
    include $path . 'includes/404.html.php';
    exit();
  }


