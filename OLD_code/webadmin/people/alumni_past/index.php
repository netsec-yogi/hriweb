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

  if (!userHasRole('Past Members Editor'))
  {
    $error = 'You don\'t have access to this page.';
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
    $mem_status_id = '';
    $present_status = '';
    $start_date = '';
    $till_date = '';
    $start_year = '';
    $till_year = '';

    $id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    include 'add.inc.php';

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

    include 'add_desig_dept.inc.php';

    include 'add_status.inc.php';
    
    header('Location: .');
    exit();
  }

  //to edit/update the details of the existing member

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    include 'edit.inc.php';

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';
	
    include 'form_validation.inc.php';

    include 'update_member.inc.php';

    $people_id = $pdo->lastInsertId();

    include 'update_desig_dept.inc.php';
    
    //insert into the link table 'people_status'
    /**
     * Update people_status table with the updated values with the same id and current_status
     */
    include 'update_status.inc.php';
    
    $msg = 'Updated Successfully!';
    header('Location: .');
    exit();
  }

  /* add/edit current affiliation to alumnus/past members*/
  if (isset($_POST['action']) AND $_POST['action'] == 'Manage Current Affiliation') 
  {
   // get the name of the member to whom new affiliation should be added

    $pageTitle = 'Add/Edit current Affiliation/Designation';
    $action = 'addaff';
    $aff_id = '';
    $affiliation_name = '';

    $id = $_POST['id'];
    $button = 'Update';

    include '/usr/src/_includes/db.inc.php';

    include 'add_edit_aff.inc.php';

    include 'form_cur_aff.html.php';
    exit();
  }

  //edit/update current affiliation/designation to past member/alumnus
  if (isset($_GET['addaff']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include 'form_cur_aff_validation.inc.php';
    
    //update with the current designation/affiliation
    include 'update_current_aff_status.inc.php';

    $msg = 'Updated Successfully!';
    header('Location: .');
    exit();
  }

  // Display the list of people (past members/alumni)
  include '/usr/src/_includes/db.inc.php';

  include 'get_past_members.inc.php';


  
