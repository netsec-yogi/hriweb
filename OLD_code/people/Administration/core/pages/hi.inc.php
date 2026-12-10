<?php 

  //connect to the database
  include '/usr/src/_includes/db.inc.php';
  //display
  $section_title = 'सदस्य: प्रशासन';
  try 
  {
    $desig_parent1 = 'Admin';
    $desig_parent2 = 'Scientific/Technical';
    $s = get_admin_info_hierarchy_hi($desig_parent1, $desig_parent2);
  } 
  catch (PDOException $e) 
  {
  	$error = 'Error fetching admin &amp; technical members: ' . $e->getMessage();
  	include $path . '_includes/error.html.php';
  	exit();
  }

  if ($s->rowCount() > 0) 
  { 
    foreach ($s as $row) 
    {
      $names[] = array(
        // 'id' => $row['id'],
        'fullname_hi'   => $row['name_hi'],
        'fullname'      => $row['name'],
        'lname'         => $row['lname'],
        'name_lower'    => $row['name_lower'],
        'desig'         => $row['desig'], 
        'desig_rank'    => $row['desig_rank'],
        'dept'          => $row['dept'], 
        'room_no'       => $row['room_no'], 
        'phone_off1'    => $row['phone_off1'],
        'phone_off2'    => $row['phone_off2'],
        'phone_res1'    => $row['phone_res1'], 
        'phone_res2'    => $row['phone_res2'], 
        'email'         => $row['email'], 
        'email2'        => $row['email2'],
        'personal_site' => $row['personal_site']);
    }

    include $path . 'people/template/people_admin_responsive-hi.html.php';

  }
  else 
  {
    include $path . 'includes/404.html.php';
    exit();
  }
