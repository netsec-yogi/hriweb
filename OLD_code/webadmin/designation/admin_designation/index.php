<?php

  $path = '/var/www/htdocs/';
  include '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '../../login.html.php'; 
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
    include '../designation.inc.php';

    //build the list of designation parents
    include '../designation_parent.inc.php';
    
    include '../form.html.php';
    exit();
  }

  //adding the new designation name

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include '../form_validation.inc.php';

    //add
    include '../add.inc.php';

    $_SESSION['success'] = 'New designation is added successfully!';

    header('Location: .');
    exit();
  }

  //to edit/update the existing designation

  if (isset($_POST['action']) and $_POST['action'] == 'Edit Details')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit Designation';
    $action = 'editform';
    $button = 'Update';

    //display desigantion deatails
    include '../display_designation.inc.php';

    //build the list of designaiton parent
    include '../designation_parent.inc.php';
    
    include '../form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php';

    //form validation
    include '../form_validation.inc.php';

    //update
    include '../update.inc.php';

    $_SESSION['success'] = 'Selected designation is updated successfully!';

    header('Location: .');
    exit();
  }

  // to add/edit designation rank
  if (isset($_POST['rank_action']) and $_POST['rank_action'] == 'Edit Hierarchy')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Add/Edit Designation Hierarchy';
    $action    = 'editrank';

    include 'form_designation_rank.html.php';
    exit();

  }
  //add/update the selected designation rank
  if (isset($_GET['editrank']))
  {
    include '/usr/src/_includes/db.inc.php';

    // form validation
    include 'form_rank_validation.inc.php';

    //add/update
    include 'update_designation_rank.inc.php';

    $_SESSION['success'] = 'Selected designation hierarchy is updated successfully';

    header('Location: .');
    exit();
  }

  // Display the list of designation names
  include '/usr/src/_includes/db.inc.php';

  include 'designation_admin.inc.php';

  //include 'designation.html.php'; 
  
  if (isset($_SESSION['success'])) { unset($_SESSION['success']); }
  if (isset($_SESSION['error'])) { unset($_SESSION['error']); }
