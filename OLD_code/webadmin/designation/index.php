<?php

  $path = '/var/www/htdocs/';
  include '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '/webadmin/login.html.php'; 
    exit();
  }

  //Only Account Adminstrator
  if (!userHasRole('Account Administrator'))
  {
    $error = 'Only Account Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new designation */

  if (isset($_GET['add']))
  {
    $pageTitle = 'New Designation';
    $action = 'addform';
    $designation_name = '';
    $designation_parent = '';
    $designation_id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of designation names
    include 'designation.inc.php';

    //build the list of designation parents
    include 'designation_parent.inc.php';
    
    include 'form.html.php';
    exit();
  }

  //adding the new designation name

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include 'form_validation.inc.php';

    //add
    include 'add.inc.php';

    header('Location: .');
    exit();
  }

  //to edit/update the existing designation

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit Designation';
    $action = 'editform';
    $button = 'Update';

    //display desigantion deatails
    include 'display_designation.inc.php';

    //build the list of designaiton parent
    include 'designation_parent.inc.php';
    
    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';

    //form validation
    include 'form_validation.inc.php';

    //update
    include 'update.inc.php';

    header('Location: .');
    exit();
  }


  // Display the list of designation names
  include '/usr/src/_includes/db.inc.php';

  include 'designation.inc.php';

  include 'designation.html.php'; 

?>
