<?php
  $path = '/var/www/htdocs/';

  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php';

  include_once '/usr/src/_includes/helpers.inc.php';

  include_once '/usr/src/_includes/_functions.inc.php';

  if (!userIsLoggedIn())
  {
  	include $path . 'webadmin/login.html.php';
  	exit();
  }

  if (!userHasRole('Hindi Translator'))
  {
  	$error = 'Only hindi translators may access this page.';
  	include $path . 'webadmin/accessdenied.html.php';
  	exit();
  }

  // if (isset($_GET['add']))
  if (isset($_POST['action']) and $_POST['action'] == 'Translate')
  {
    $pageTitle = 'Latest News';
    $action = 'addform';
    $button = 'Translate';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of news 
    include 'add.inc.php';

    include 'form.html.php';
    exit();
  }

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

  //Edit individual news items
  
  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit News';
    $action = 'editform';
    $button = 'Update News';

    //fetch the news item to edit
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

  if (isset($_GET['action']) and $_GET['action'] == 'search')
  {
    include '/usr/src/_includes/db.inc.php';

    include 'searchform.inc.php';

    include 'news.html.php';
    exit();
  }

  // Display search form
  include '/usr/src/_includes/db.inc.php';

  include 'display_searchform.inc.php';

  include 'searchform.html.php';
