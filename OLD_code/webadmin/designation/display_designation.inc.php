<?php 
	//display the designation details
  try
  {
    $designation_id = html(trim($_POST['designation_id']));
    $s = edit_designation($designation_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired designation name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $designation_id     = $row['designation_id'];
  $designation_parent = $row['designation_parent']; 
  $designation_name   = $row['designation_name'];
  
  //display the list of designation_parent with the one selected marked as true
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
      'selected' => TRUE);
  }
 