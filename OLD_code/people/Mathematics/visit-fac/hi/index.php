<?php 
  $path = getcwd() . '/../../../../';

  include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';

  //connect to the database
  include '/usr/src/_includes/db.inc.php';

  //display
  $section_title = 'गणित: अतिथि संकाय / वैज्ञानिक';
  try 
  {
     $dept = 'Mathematics';
     $desig_parent = 'Visiting Faculty';
     $s = get_academic_members_info_hi($dept, $desig_parent);
  } 
  catch (PDOException $e) 
  {
     $error = 'Error fetching names: ' . $e->getMessage();
     include $path . '_includes/error.html.php';
     exit();
  } 

  if ($s->rowCount() > 0) 
  {
    foreach ($s as $row) {
      $names[] = array(
        // 'id' => $row['id'],
        /*'fname_hi' => $row['fname_hi'], 
        'mname_hi' => $row['mname_hi'],*/ 
        'name_hi' => $row['name_hi'],
        'lname' => $row['lname'], 
        // 'lname_hi' => $row['lname_hi'], 
        //'fullname' => $row['fullname'],
        'research_area' => $row['research_area'],
        // 'desig' => $row['desig'], 
        'desig_hi' => $row['desig_hi'], 
        'dept' => $row['dept'], 
        'dept_hi' => $row['dept_hi'],
        'room_no' => $row['room_no'], 
        'phone_off1' => $row['phone_off1'],
        'phone_off2' => $row['phone_off2'],
        'phone_res1' => $row['phone_res1'], 
        'phone_res2' => $row['phone_res2'], 
        'email' => $row['email'], 
        'email2' => $row['email2'],
        'personal_site' => $row['personal_site']);
    }

    // $h1 = "गणित के संकाय सदस्य";
    include $path . 'people/template/people_responsive_hi.html.php';
  }
  else 
  {
    include $path . 'includes/404.html.php';
    exit();
  }

