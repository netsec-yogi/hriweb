<?php 
	try
  {
    $id             = html(trim($_POST['id']));
    $designation_id = html(trim($_POST['designation_id']));
    
    $s = edit_designation_details($id, $designation_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the requested designation details.';
    include $path .  '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $pageTitle      = 'Edit Details';
  $action         = 'editform';
  $id             = $row['id'];
  $name           = $row['name'];
  $designation_id = $row['designation_id'];
  $designation    = $row['desig'];
  $start_date     = $row['start_date'];
  $till_date      = $row['till_date'];
  $current_status = $row['current_status'];
  $mem_status     = $row['mem_status'];

  $button = 'Update Details';

  include '../alumni_past/get_desig_dept_subgp_status.inc.php';


