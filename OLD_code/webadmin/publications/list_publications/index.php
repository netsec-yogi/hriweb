<?php  
  
  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include $path . 'webadmin/login.html.php'; 
    exit();
  }

  if ((!userHasRole('Publication Editor')) and (!userHasRole('Profile Publication Editor')))
  {
    $error = 'Only Publication Editors may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /* to add a new publication */

  // if (isset($_GET['add']))
  if (isset($_POST['action']) and $_POST['action'] == 'Add new Publication')
  {
    //(i) fetching details using form submission
    $pageTitle      = 'New Publication';
    $action         = 'addform';

    $pub_title              = '';
    $arxiv_id               = '';
    $arxiv_url              = '';
    $journal_name           = '';
    $link_url               = '';
    $preprint_pub           = '';
    $pub_year               = '';
    $journal_book_conf_proc = '';
    $author_id              = '';
    $author_email           = '';
    $author_email2          = '';
    $author_names           = '';
    $author_hri             = '';
    $other_authors          = '';
    $Top5                   = '0';
    $publication_id         = '';
    $id                     = '';
    $author_belong_hri      = 'yes';
 
    $button         = 'add';

    include '/usr/src/_includes/db.inc.php';

    include 'add.inc.php';

    //build the list of academic members of HRI

    include 'form_author_publications.html.php';
    exit();
  }

  /* (ii) adding details to the database */

  if (isset($_POST['action']) and $_POST['action'] == 'add')
  {
    include '/usr/src/_includes/db.inc.php';
	
    //form validation
    include 'form_authors_publications_validation.inc.php';

    //INSERT the submitted details into the publications table
    include 'add_publications.inc.php';

    $publication_id = $pdo->lastInsertId();

    //INSERT the submitted details into the pub_authors_link table
    if (isset($_POST['author_hri'])) 
    {
      include 'add_authors.inc.php';
    }

    $msg = '';
    $success = 'New publication added Successfully!';

    //split the author_id(s) into separate ones using preg_spilit() and save 
    $authorid = preg_split("/[\s,]+/", $author_hri);
    foreach ($authorid as $key => $value) 
    {
      if ($_POST['id'] == $value) { $_POST['id'] = $value; }
    }  

   header('Location: /webadmin/'); 
    exit();
  }

  /*---------------------------------------------------------------------*/
  /* to edit existing publications*/
  
  if (isset($_POST['action']) and $_POST['action'] == 'Edit Publication') 
  {
    include '/usr/src/_includes/db.inc.php'; 

    $id = $_POST['id'];
    $publication_id = $_POST['publication_id'];

    include 'get_pub_details.inc.php';

    $button = 'Update Details'; 
    


    //get the list of collaborators from HRI
    include 'get_authors_dept.inc.php';

    include 'form_publications.html.php';
    exit();
  }

  //updating the details
  // if(isset($_GET['editform'])) 
  if (isset($_POST['action']) and $_POST['action'] == 'Update Details')
  {
    include $path . '_includes/db.inc.php';

    //form validation
    include 'form_publications_validation.inc.php';

    //update publications table
    include 'update_publications.inc.php';

    $publication_id = $pdo->lastInsertId();
 
    header('Location: /webadmin/'); 
    // include 'publications.inc.php';
    exit();
   
  }

 /**
    *-------------------------------------------------------------------
  **/
 //edit the list of top5 for a particular author
  if (isset($_POST['action']) and $_POST['action'] == 'Manage Top5') 
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit';
    $id = $_POST['id'];
    $publication_id = $_POST['publication_id'];

    //$action = 'editform';
    $button = 'Update';

    include 'get_top5.inc.php';

    include 'form_top5.html.php';
    exit();
  }

  //if (isset($_GET['editform']))
  if (isset($_POST['action']) and $_POST['action'] == 'Update')
  {
    include '/usr/src/_includes/db.inc.php';
    //form vaidation
    include 'form_top5_validation.inc.php'; 

    //update
    include 'update_top5.inc.php';

    header('Location: /webadmin/');
    // include 'publications.inc.php';
    exit();
  }

  /**
    *-------------------------------------------------------------------
  **/
  //edit authors
  if (isset($_POST['action']) and $_POST['action'] == 'Edit Authors') 
  {
    include '/usr/src/_includes/db_admin.inc.php';

    $pageTitle = 'Manage Authors';
    $id = html(trim($_POST['id'])); 
    $publication_id = html(trim($_POST['publication_id'])); 

    //$action = 'editform';
    $button = 'Update Authors';

    //build the list of authors and discipline
    include 'get_pub_details.inc.php';

    include 'get_authors_dept.inc.php';

    include 'form_authors.html.php';

    exit();

  }

  //update authors of the selected publication
  if (isset($_POST['action']) and $_POST['action']  == 'Update Authors')
  {
    include '/usr/src/_includes/db_admin.inc.php';

    include 'form_authors_validation.inc.php';

    $Top5 = 0;

    include 'update_authors.inc.php';

    header('Location: /webadmin/');
    // include 'publications.inc.php';
    exit();
  }

  /**
    *-------------------------------------------------------------------
  **/

  //to delete the selected publication
  if (isset($_POST['action']) and $_POST['action'] == 'Delete') 
  {
    include '/usr/src/_includes/db_admin.inc.php';

    $id = $_SESSION['id'];
    $publication_id = html(trim($_POST['publication_id']));
    include 'delete_publications.inc.php';

    header('Location: /webadmin/');
    exit();
  }

  /**
    *-------------------------------------------------------------------
  **/

  /* build the list of publications*/
  if (isset($_POST['action']) OR isset($_POST['id']))
  {
    include 'publications.inc.php';
    exit();
  }

  include 'publications.inc.php';
