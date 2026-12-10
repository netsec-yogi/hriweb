<?php

  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '../../login.html.php'; 
    exit();
  }

  if (!userHasRole('People Editor'))
  {
    $error = 'Only Account Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new member */

  if (isset($_GET['add']))
  {
    $pageTitle = 'New Member';
    $action = 'addform';
    $first_name = '';
    $middle_name = '';
    $last_name = '';
    $gender = '';
    $designation_id = '';
    $designation_name = '';
    $discipline_id = '';
    $discipline_name = '';
    $subgp_id = '';
    $subgp_name = '';
    $room_no = '';
    $phone_off1 = '';
    $phone_off2 = '';
    $phone_res1 = '';
    $phone_res2 = ''; 
    $fax = '';
    $email = '';
    $email2 = '';
    $mem_status_id = '';
    $present_status = '';
    $personal_site = '';
    $research_area = '';
    $interest_area = '';
    $id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    include '../add.inc.php';
    
    include '../form.html.php';
    exit();
  }

  //adding the details of the new member

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    include '../form_validation.inc.php'; 
    
    include '../add_member.inc.php';
    
    $people_id = $pdo->lastInsertId();

    //insert into the link table 'mem_desig_discipline'
    include '../alumni_past/add_desig_dept.inc.php';

    //insert into the link table 'people_status'
    include '../add_status.inc.php';

    //insert into users table if needed
    include '../add_users.inc.php';

    header('Location: .');
    exit();
  }

  //to edit/update the details of the existing member

  if (isset($_POST['action']) and $_POST['action'] == 'Edit Profile')
  {
    include '/usr/src/_includes/db.inc.php';

    include '../edit.inc.php';
    
    include '../form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';

    include '../form_validation.inc.php'; 

    include '../update_member.inc.php';

    $people_id = $pdo->lastInsertId();
    
    /** 
    * Remove all existing entries for the member from the 
    * 'mem_desig_discipline' table before INSERTing the 
    * updated entries in the form.
    */
    include '../update_desig_dept_subgp.inc.php';
    
    //insert into the link table 'people_status'
    /**
     * First check for previous entry and make it as 'past position';
     * then, insert the updated values in new row
     */
    include '../update_status.inc.php';
    //insert into users table if needed
    include '../update_users.inc.php';
    
    $msg = 'Updated Successfully!';
    header('Location: .');
    exit();
  }

  // Display the list of people
  include '/usr/src/_includes/db.inc.php';

  include 'get_admin_members.inc.php';
