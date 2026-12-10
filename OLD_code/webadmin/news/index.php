<?php
  $path = '/var/www/htdocs/';

  include '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php';

  include_once '/usr/src/_includes/helpers.inc.php';

  include_once '/usr/src/_includes/_functions.inc.php';

  if (!userIsLoggedIn())
  {
  	include 'webadmin/login.html.php';
  	exit();
  }

  if (!userHasRole('News Editor'))
  {
  	$error = 'Only News Editors may access this page.';
  	include $path . 'webadmin/accessdenied.html.php';
  	exit();
  }

  if (isset($_GET['add']))
  {
    $pageTitle = 'Latest News';
    $action = 'addform';
    $news_id = ''; 
    $news_title = '';
    $news_content = '';
    $news_content2 = 'for more details';
    $url = '';
    $news_date = '';
    $current_archive = '';
    $awards_other = '';
    $button = 'Add news';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of news in English
    include 'get_news.inc.php';

    include 'get_news_category.inc.php';
    

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['addform']))
  {
    include $path . '_includes/db.inc.php';

    // formvalidation
    include 'form_validation.inc.php';

    //Add news
    include 'add_news.inc.php';

    header('Location: .');
    exit();
  }

  //Edit individual news items
  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    //build the list of news category
    include 'get_news_category.inc.php';

    $pageTitle = 'Edit News';
    $action = 'editform';
    
    $button = 'Update News';

    //fetch newsitem
    include 'edit_news.inc.php';

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php';

    //form validation
    include 'form_validation.inc.php';

    // update
    include 'update.inc.php';

    header('Location: .');
    exit();
  }

  //delete news
  if (isset($_POST['action']) and $_POST['action'] == 'Delete')
  {
    include '/usr/src/_includes/db_admin.inc.php';

    //Delete row
    include 'delete.inc.php';

    header('Location: .');
    exit();
  }

  if (isset($_GET['action']) and $_GET['action'] == 'search')
  {
    include '/usr/src/_includes/db.inc.php';

    //display search results
    include '../hi/news_hi/searchform.inc.php';

    include 'news.html.php';
    exit();
  }

  // Display search form
  include '/usr/src/_includes/db.inc.php';

  include '../hi/news_hi/display_searchform.inc.php';


  include 'searchform.html.php';
