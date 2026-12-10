<?php

  $path = '/var/www/htdocs/';
  include '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '../login.html.php'; 
    exit();
  }

  //Only Account Adminstrator
  if (!userHasRole('Account Administrator'))
  {
    $error = 'Only Account Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new designation_parent */

  if (isset($_GET['add']))
  {
    $pageTitle = 'New Designation';
    $action = 'addform';
    $parent_name = '';
    $parent_id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of designation_parent names
    include 'designation_parent.inc.php';
    
    include 'form.html.php';
    exit();
  }

  //adding the new designation_parent name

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

  //to edit/update the existing designation_parent

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit Designation';
    $action = 'editform';
    $button = 'Update';

    include 'display_designation_parent.inc.php';
    
    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php';

    //form validation
    include 'form_validation.inc.php';

    //update
    include 'update.inc.php';

    header('Location: .');
    exit();
  }


  // Display the list of designation_parent names
  include '/usr/src/_includes/db.inc.php';

  include 'designation_parent.inc.php';

  include 'designation_parent.html.php'; 

?>
