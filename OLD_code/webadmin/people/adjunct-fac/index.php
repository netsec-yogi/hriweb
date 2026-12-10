<?php

  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include $path . 'webadmin/login.html.php'; 
    exit();
  }

  if (!userHasRole('People Editor') || !userHasRole('Past Members Editor'))
  {
    $error = 'You don\'t have access to this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new adjunct faculty */
  if (isset($_GET['add']))
  {
    $pageTitle = 'New Member';
    $action = 'addform';
    $first_name = '';
    $middle_name = '';
    $last_name = '';
    $gender = '';
    $current_desig_id = '';
    $current_designation_name = '';
    $current_aff_id = '';
    $discipline_id = '';
    $discipline_name = '';
    $subgp_id = '';
    $subgp_name = '';
    $email = '';
    $research_area = '';
    $interest_area = '';
    $url_adjunct_fac='';
    $mem_status_id = '';
    $present_status = '';
    $start_date = '';
    $till_date = '';
    $start_year = '';
    $till_year = '';

    $id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    include '../alumni_past/add.inc.php';

    include 'form.html.php';
    exit();
  }

  //adding the details of the new member

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 
    
    include 'form_validation.inc.php';

    include 'add_member.inc.php';

    $people_id = $pdo->lastInsertId();

    include 'add_status_email_url.inc.php';

    $_SESSION['people_id'] = $id;
    $_SESSION['msg'] = 'New adjunct faculty added successfully!';
    $msg = html($_SESSION['msg']);
    
    header('Location: .');
    exit();
  }

  //to edit/update the details of the adjunct faculty for the selected status

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $id = html(trim($_POST['id'])); 
    $mem_status_id = html(trim($_POST['mem_status_id'])); 
    $mem_status = html(trim($_POST['mem_status']));  

    include 'edit.inc.php';

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php';

    include 'form_validation.inc.php';

    include 'update_member.inc.php';

    $people_id = $pdo->lastInsertId();

    //update the link table 'people_status'
    include 'update_desig_dept.inc.php';
        
    $_SESSION['people_id'] = $id;
    $_SESSION['msg'] = 'Updated Successfully!';
    $msg = html($_SESSION['msg']);

    header('Location: .');
    exit();
  }

  //to delete a selected row from the table 'people_status'

  if (isset($_POST['action']) and $_POST['action'] == 'Delete')
  {
    include '/usr/src/_includes/db_admin.inc.php';

    $id = html(trim($_POST['id'])); 
    $mem_status_id = html(trim($_POST['mem_status_id'])); 

    include 'delelte.inc.php';

    $_SESSION['people_id'] = $id;
    $_SESSION['response_msg'] = 'The selected info is deleted!';
    $response_msg = html($_SESSION['response_msg']);

    header('Location: .');
    exit();
  }

  /* add/edit current affiliation to alumnus/past members*/
  if (isset($_POST['action']) AND $_POST['action'] == 'Manage Current Affiliation') 
  {
   // get the name of the member to whom new affiliation should be added

    $pageTitle = 'Add/Edit Designation & Affiliation';
    $action = 'addaff';
    $button = 'Update';
    
    $id            = html(trim($_POST['id']));
    $mem_status_id = html(trim($_POST['mem_status_id']));
    $mem_status    = html(trim($_POST['mem_status']));

    include '/usr/src/_includes/db.inc.php';

    // fetch name
    include $path . 'webadmin/get_member_name.inc.php';

    // fetch the designation and affiliation of the member for this status
    include '../alumni_past/get_current_aff_desig.inc.php';

    include '../alumni_past/add_edit_aff.inc.php';

    include 'form_cur_aff.html.php';
    exit();
  }

  //edit/update current affiliation/designation to past member/alumnus
  if (isset($_GET['addaff']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include '../alumni_past/form_cur_aff_validation.inc.php';
    
    //update with the current designation/affiliation
    include '../alumni_past/update_current_aff_status.inc.php';

    $_SESSION['people_id'] = $id;
    $_SESSION['msg'] = 'Designation and Affiliation for the designated status of the member updated Successfully!';

    header('Location: .');
    exit();
  }

  // Display the list of people (past members/alumni)
  include '/usr/src/_includes/db.inc.php';

  include 'get_all_adjunct_fac.inc.php';

  // Delete the $msg variable as it should not appear while reloading this page
  if (isset($_SESSION['msg'])) { unset($_SESSION['msg']); }
  if (isset($_SESSION['response_msg'])) { unset($_SESSION['response_msg']);}


  
