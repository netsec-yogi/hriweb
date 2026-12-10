<?php 
  try
  {
    $people_id = html(trim($_POST['id']));
    $s = edit_member($people_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching details.';
    include $path .  '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $pageTitle = 'Edit Details';
  $action = 'editform';
  $first_name = $row['first_name'];
  $middle_name = $row['middle_name'];
  $last_name = $row['last_name']; 
  $gender = $row['gender'];
  $room_no = $row['room_no'];
  $phone_off1 = $row['phone_off1'];
  $phone_off2 = $row['phone_off2'];
  $phone_res1 = $row['phone_res1'];
  $phone_res2 = $row['phone_res2']; 
  $fax = $row['fax'];
  $email = $row['email'];
  $email2 = $row['email2'];
  $research_area = $row['research_area'];
  $interest_area = $row['interest_area'];
  $mem_status_id = $row['mem_status_id'];
  $personal_site = $row['personal_site'];

  $id = $row['id'];
  $button = 'Update Details';
  $button2 = 'Visit the profile of ' .$first_name . ' ' . $middle_name . ' ' . $last_name; 

  $msg = '';

  if ($row['personal_site'] == 'yes') { $personal_site = TRUE; }
  else { $personal_site = FALSE; }

  include 'alumni_past/get_desig_dept_subgp_status.inc.php';

