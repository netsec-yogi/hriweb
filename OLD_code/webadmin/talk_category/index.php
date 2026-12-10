<?php

  // $path = '/Applications/MAMP/htdocs/HRI-official/test2/';
  $path = getcwd() . '/../../';
  include '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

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

  /** to add a new talk_category */

  if (isset($_GET['add']))
  {
    $pageTitle = 'New Talk Category';
    $action = 'addform';
    $talk_category_name = '';
    $talk_category_name_hi = '';
    $talk_category_id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of talk_category names
    include 'talk_category.inc.php';


    include 'form.html.php';
    exit();
  }

  //adding the new talk_category name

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

  //to edit/update the existing talk_category

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit talk_category';
    $action = 'editform';
    $button = 'Update';

    include 'display_talk_category.inc.php';
    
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


  // Display the list of talk_category names
  include '/usr/src/_includes/db.inc.php';

  include 'talk_category.inc.php';

  include 'talk_category.html.php'; 

?>
