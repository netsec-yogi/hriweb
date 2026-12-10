<?php

  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '../login.html.php'; 
    exit();
  }

  //only Hindi translators
  if (!userHasRole('Hindi Translator'))
  {
    $error = 'Only hindi translator can access this page.';
    include '../accessdenied.html.php';
    exit();
  }

  /** to add a new designation */

  // if (isset($_GET['add']))
  if (isset($_POST['action']) and $_POST['action'] == 'Translate')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Translate designation Name in Hindi';
    $action = 'addform';
    $button = 'Add';

    include 'add.inc.php';

    include 'form.html.php';
    exit();
  }

  //adding the new designation name

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include 'form_validation.inc.php';

    //update
    include 'update.inc.php';

    header('Location: .');
    exit();
  }

  //to edit/update the existing designation

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit designation Name in Hindi';
    $action = 'editform';
    $button = 'Update';

    include 'add.inc.php';
    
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


  // Display the list of designation names in English which are to be translated in Hindi
  include '/usr/src/_includes/db.inc.php';

  include 'designation.inc.php';

  include 'designation.html.php'; 

