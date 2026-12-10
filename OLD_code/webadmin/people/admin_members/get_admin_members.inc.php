<?php 
	//fetch the list of all members
  try
  {
    $s = get_all_admin_members();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $members[] = array('id' => $row['id'], 'first_name' => $row['first_name'], 
                      'middle_name' => $row['middle_name'], 'last_name' => $row['last_name'], 
                      'research_area' => $row['research_area']);
  }


  include '../people.html.php'; 
