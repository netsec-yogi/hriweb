<?php 
    // get the details of the member to be edited
    try
    {
      $people_id = $_POST['id'];
      $s = edit_past_member($people_id);
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching details.';
      include $path . '_includes/error.html.php';
      exit();
    }

    $row = $s->fetch();

    $pageTitle = 'Edit Details';
    $action = 'editform';
    $first_name = $row['first_name'];
    $middle_name = $row['middle_name'];
    $last_name = $row['last_name']; 
    $gender = $row['gender'];
    $start_date = $row['start_date'];
    $till_date = $row['till_date'];
    $start_year = $row['start_year'];
    $till_year = $row['till_year'];
    $mem_status_id = $row['mem_status_id'];

    $id = $row['id'];
    $button = 'Update Details';

    $msg = '';
	
    include 'get_desig_dept_subgp_status.inc.php';
