<?php 

	$path = getcwd() . '/../../../';

	include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include $path . 'webadmin/login.html.php'; 
    exit();
  }

   //Check the role of the user
  if (!userHasRole('Telephone Directory Editor'))
  {
    $error = 'Sorry, you do not have permission to accesss this page. ';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  } 

  /* --------------------------------------------------------------------------- */

  // To add a new number
  if (isset($_GET['add'])) 
  {
    $pageTitle = 'Add New HRI Direct Telephone Number or Common Services';
    $action = 'addform';
    $id = '';
    $common_service = '';
    $telephone = '';
    $button = 'add';

    include '/usr/src/_includes/db.inc.php';

    include $path . 'webadmin/tele-directory/form.html.php';
    exit();
  }

  //adding the details
  if (isset($_GET['addform'])) 
  {
    // echo '<pre>'; print_r($_POST); echo '</pre>';
    include '/usr/src/_includes/db.inc.php'; 

    include $path . 'webadmin/tele-directory/form-validate.inc.php';

    //insert data into the talks table
    include $path . 'webadmin/tele-directory/add_number.inc.php';

    $msg = 'New entry added.';

    header('Location: .');
    exit(); 
  }

  /* --------------------------------------------------------------------------- */

  //To edit/update an existing number
  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit telephone number(s)';
    $action = 'editform';   

    $button = 'Update Details';

    include $path . 'webadmin/tele-directory/edit_number.inc.php';

    include $path . 'webadmin/tele-directory/form.html.php';
    exit();
  }

  //to edit the details
  if (isset($_GET['editform']))
  {
    // echo '<pre>'; print_r($_POST); echo '</pre>';
    include '/usr/src/_includes/db.inc.php';

    include $path . 'webadmin/tele-directory/form-validate.inc.php';

    // update talks table
    include $path . 'webadmin/tele-directory/update_number.inc.php';

    $msg = 'Selected entry is updated successfully!';


    header('Location: .');
    exit();
  }

/* ----------------------------------------------------------------------------- */
  //  delete the details
  
  // to delete an existing number
  if (isset($_POST['action']) and $_POST['action'] == 'Delete') 
  {
    //  check the previlege
    if (!userHasRole('Account Administrator')) 
    {
      $error = 'Sorry, you do not have permission to delete. ';
      include $path . 'webadmin/accessdenied.html.php';
      exit();
    }
    else 
    {
      include '/usr/src/_includes/db_admin.inc.php';

      include $path . 'webadmin/tele-directory/delete.inc.php';

      $msg = 'Selected item is deleted';

      header('Location: .');
      exit();
    }
  }

/* ----------------------------------------------------------------------------- */


  // Display the list 
  include '/usr/src/_includes/db.inc.php';

  $pageTitle = 'Manage HRI Direct/EPABX/Fax Numbers';
  //$msg = '';

  include 'common_services.inc.php';

