<?php 
	// get the details of the member to be edited
    try
    {
     $s = edit_adjunct_fac($id, $mem_status_id);
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching details.' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }

    $row = $s->fetch();

    $pageTitle          = 'Edit Details';
    $action             = 'editform';
    $action_details     = 'editdetails';
    
    $first_name         = $row['first_name'];
    $middle_name        = $row['middle_name'];
    $last_name          = $row['last_name']; 
    $name               = $row['name'];
    $gender             = $row['gender'];
    $research_area      = $row['research_area'];
    $interest_area      = $row['interest_area'];
    
    $start_date         = $row['start_date'];
    $till_date          = $row['till_date'];
    $start_year         = $row['start_year'];
    $till_year          = $row['till_year'];
    $email              = $row['email'];
    $url_adjunct_fac    = $row['url'];
    $present_status     = $row['current_status'];

    $id                 = $row['id'];
    $button             = 'Update Details';

    $msg                = '';
	
	include 'get_desig_dept_subgp_status.inc.php';
