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

  /* to add a new designation*/
  if (isset($_POST['action']) and $_POST['action'] == 'Add new designation') 
  {
  	$id = html($_POST['id']);
  	$action = 'addform';
  	$designation = '';
  	$start_date = '';
  	$till_date = '';
  	$mem_status_id = '';
  	$button = 'add';

	  include '/usr/src/_includes/db.inc.php';

	  // fetch name
	  include $path . 'webadmin/get_member_name.inc.php';
  	$pageTitle = 'Add New Designation to ' . $name;

	  include '../add.inc.php';

	  include 'form.html.php';
	  exit();
  }

  // adding new designation
  if (isset($_GET['addform']))
  {
  	include '/usr/src/_includes/db.inc.php';

  	include 'form_validation.inc.php';

  	include 'add_designation.inc.php';

  	$_SESSION['people_id'] = $id;
  	$_SESSION['msg'] = 'New designation is added successfully!';

	  header('Location: .');
  	exit();
  }

  // Edit start, till dates and status of the designation
  if (isset($_POST['action']) and $_POST['action'] == 'Edit Details') 
  {
  	include '/usr/src/_includes/db.inc.php';

  	// fetch the details
  	include 'edit.inc.php';

  	include 'form_details.html.php';
  	exit();

  }

  if (isset($_GET['editform'])) 
  {
  	include '/usr/src/_includes/db.inc.php';

    include 'form_validation.inc.php'; 

    //update details in the link table 'people_status'
    include 'update_status.inc.php';

    $_SESSION['people_id'] = $id;
  	$_SESSION['msg'] = 'Updated successfully!';

  	header('Location: .');
  	exit();
  }

  // Delete a designation of the selected member
  if (isset($_POST['action']) and $_POST['action'] == 'Delete') 
  {
  	$id = html(trim($_POST['id']));
  	$designation_id = html(trim($_POST['designation_id']));

  	include '/usr/src/_includes/db_admin.inc.php';
  	
  	include 'delete.inc.php';

  	$_SESSION['people_id'] = $id;
  	$_SESSION['msg'] = 'Deleted!';

  	header('Location: .');
  	exit();
  }

  //display the list of current & past postions/designations
  include '/usr/src/_includes/db.inc.php';

  // id
  if (isset($_SESSION['people_id'])) { $id = $_SESSION['people_id']; }
  else { $id = html($_POST['id']); }

  // fetch name
  include $path . 'webadmin/get_member_name.inc.php';

  $pageTitle = 'Manage Current &amp; Past designation(s) of ' . $name; 
  if (isset($_SESSION['msg'])) { $msg = $_SESSION['msg']; }

  // fetch the current & past designation(s) of the member 
	include 'get_current_past_positions.inc.php';

  // display the current & past designation(s) of the member 
  	include 'display_positions.html.php';
  
  // Delete the $msg variable as it should not appear while reloading this page
  if (isset($_SESSION['msg'])) { unset($_SESSION['msg']); }

  if (isset($_SESSION['response_msg'])) { unset($_SESSION['response_msg']);}
