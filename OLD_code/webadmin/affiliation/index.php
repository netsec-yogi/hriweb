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
  if (!userHasRole('Past Members Editor') and !userHasRole('Astro Editor') and 
      !userHasRole('Colloquia Editor') and !userHasRole('CondMat Editor') and 
      !userHasRole('Math Editor') and !userHasRole('Neutrino Editor') and 
      !userHasRole('Pheno Editor') and !userHasRole('QIC Editor') and 
      !userHasRole('Strings Editor'))
  {
    $error = 'Only Account Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new affiliation */

  if (isset($_GET['add']))
  {
    $id = $_SESSION['id'];
    $pageTitle = 'New affiliation';
    $action = 'addform';
    $aff_name = '';
    $aff_name_hi = '';
    $place = '';
    $place_hi = '';
    $country = '';
    $country_hi = '';
    $aff_acronym = '';
    $aff_acronym_hi = '';
    $aff_id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of affiliation names
    include 'aff_details.inc.php';
    
    include 'form.html.php';
    exit();
  }

  //adding the new affiliation name

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //fetch the name of the member
    $id = $_SESSION['id'];
    include '../get_member_name.inc.php';

    //form validation
    include 'form_validation.inc.php';

    //add
    include 'add.inc.php';

    header('Location: .');
    exit();
  }

  //to edit/update the existing affiliation

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit affiliation';
    $action = 'editform';
    $button = 'Update';

    //display desigantion deatails
    include 'display_affiliation.inc.php';

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php';

    //fetch the name of the member
    $id = $_SESSION['id'];
    include '../get_member_name.inc.php';

    //form validation
    include 'form_validation.inc.php';

    //update
    include 'update.inc.php';

    header('Location: .');
    exit();
  }


  // Display the list of affiliation names
  include '/usr/src/_includes/db.inc.php';

  include 'affiliation.inc.php';

  include 'affiliation.html.php'; 


