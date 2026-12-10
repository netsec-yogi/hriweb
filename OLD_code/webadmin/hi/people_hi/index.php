<?php

  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include 'webadmin/login.html.php'; 
    exit();
  }

  if (!userHasRole('Hindi Translator'))
  {
    $error = 'Only Hindi Translators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new member */

  if (isset($_POST['action']) and $_POST['action'] == 'Add Hindi Name')
  {
    $pageTitle = 'Translate the following Name in Hindi';
    $action = 'editform';
    
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    //fetch the name to be translated
    include 'add.inc.php';

    include 'form.html.php';
    exit();
  }

  //adding the details of the new member

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include 'form_validtion.inc.php';

    //Add Hindi Name in the database
    include 'add_name.inc.php';
    
    header('Location: .');
    exit();
  }

  //to edit/update hindi Name

  if (isset($_POST['action']) and $_POST['action'] == 'Edit Hindi Name')
  {
    $pageTitle = 'Edit the following Name in Hindi';
    $action = 'editform';
    
    $button = 'Update';

    include '/usr/src/_includes/db.inc.php';

    //fetch the name to be translated
    include 'add.inc.php';

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include 'form_validtion.inc.php';

    //Add Hindi Name in the database
    include 'add_name.inc.php';

    header('Location: .');
    exit();
  }

  // Display list of people
  include '/usr/src/_includes/db.inc.php';
  include 'people.inc.php';

 
