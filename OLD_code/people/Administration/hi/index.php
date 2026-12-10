<?php 
  $path = getcwd() . '/../../../';

  include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/functions.inc.php';
  //connect to the database
  include  '/usr/src/_includes/db.inc.php';
  //display
  $section_title = 'गणित के संकाय सदस्य';
  try 
  {
	  $desig_parent1 = 'Admin';
 	 $desig_parent2 = 'Scientific/Technical';
  	$s = get_admin_members_info_hi($desig_parent1, $desig_parent2);
} 
catch (PDOException $e) 
{
   $error = 'Error fetching names: ' . $e->getMessage();
	include $path . '_includes/error.html.php';
	exit();
} 

if ($s->rowCount() > 0)
{
  echo $s->rowCount();
  foreach ($s as $row) 
  {
    $names[] = array(
      'name_hi' => $row['name_hi'], 
      'name_lower' => $row['name_lower'],
      'lname' => $row['lname'], 
      'research_area' => $row['research_area'],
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
  include $path . 'people/template/admin_responsive_hi.html.php';
}
else 
{
  include $path . 'includes/404.html.php';
  exit();
}

