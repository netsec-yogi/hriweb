<?php  
	
  $path = getcwd() . '/../../../../';

  include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
  require_once '/usr/src/_includes/access.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php'; 
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include $path . 'webadmin/login.html.php'; 
    exit();
  }

   //Check the role of the user
  if (!userHasRole('Math Editor'))
  {
    $error = 'Sorry, you do not have permission to accesss this page. ';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  } 

  //to add new  talk
  if (isset($_GET['add'])) 
  {
  	$pageTitle = 'Add New Mathematics Seminar';
  	$action = 'addform';
    	$id = '';
  	$talk_title = '';
  	$talk_title_hi = '';
  	$speaker_id = '';
  	$speaker_name = '';
  	$aff_id = '';
  	$affilitaion_name = '';
  	$day = '';
  	$talk_time = '';
  	$tentative_year = '';
  	$talk_id = '';
  	$talk_category_id = 6;
    	$first_name = '';
    	$middle_name = '';
   	$last_name = '';
    	$aff_name = '';
    	$place = '';
    	$country = '';
    	$aff_acronym = '';
    	$discipline_id = '';
    	$subgp_id = '';
  	$button = 'add';

  	include '/usr/src/_includes/db.inc.php';

  	//build the list of speakers
  	include $path . 'webadmin/talks/display_speakers.inc.php';

  	//build the list of affiliation
    	include $path . 'webadmin/talks/display_affiliations.inc.php';
  	
    	// Build the list of disciplines/departments & subgroups
    	include $path . 'webadmin/talks/display_depts_subgps.inc.php';


  	include $path . 'webadmin/talks/form.html.php';
  	exit();
  }

  //adding the details of new HRI colloquia
  if (isset($_GET['addform'])) 
  {
    	include '/usr/sr/_includes/db.inc.php'; 

    	include $path . 'webadmin/talks/form-validate.inc.php';

     	//insert data into the talks table
     	include $path . 'webadmin/talks/add_talk.inc.php';

     	$id = $pdo->lastInsertId();

     	//add the data into talks_category_discipline_subgroups
     	include $path . 'webadmin/talks/add_talk_cat_dept_subgp.inc.php';
     

     	//insert into talks_speaker_affiliation table (to give provision for multiple affiliation to a speaker)
     	include $path . 'webadmin/talks/add_talk_speaker_affiliations.inc.php';


	header('Location: .');
    	exit();	
  }
/* ---------------------------------------------------------------------------------------------------- */

  //To edit/update details of an existing talk entry
  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit talk';
    $action = 'editform';

    
    $talk_category_id = 6;
   
    
    $button = 'Update Details';

    include $path . 'webadmin/talks/edit_talk.inc.php';
    $id = $row['id'];

    //get the selected speaker
    //build the list of speakers with the selected one marked as selected
    include $path . 'webadmin/talks/display_speakers.inc.php';

    //get the selected affiliation  
    include $path . 'webadmin/talks/get_affiliation.inc.php';


    //get the discipline/department of the selected speaker
    include $path . 'webadmin/talks/get_dept.inc.php';
    include $path . 'webadmin/talks/get_subgps.inc.php';

    include $path . 'webadmin/talks/form.html.php';
    exit();
  }

  //to edit the details
  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';

    include $path . 'webadmin/talks/form-validate.inc.php';

    // update talks table
    include $path . 'webadmin/talks/update_talk.inc.php';

    //$talk_id = $pdo->lastInsertId();
    //update the link table (talk_category_discipline_subgps)
    /** 
    * Remove all existing entries for the member from the 
    * 'talk_category_discipline_subgps' table before INSERTing the 
    * updated entries in the form.
    */
   
    include $path . 'webadmin/talks/update_talk_cat_dept_subgp.inc.php';
    
    //update the link table (talks_speaker_affiliation)
    /** 
    * Remove all existing entries for the member from the 
    * 'talks_speaker_affiliation' table before INSERTing the 
    * updated entries in the form.
    */
    include $path . 'webadmin/talks/update_talk_speaker_affiliation.inc.php';

    header('Location: .');
    exit();
  }

/* ---------------------------------------------------------------------------------------------------- */

  //Delete duplicate entries
  if (isset($_POST['action']) and $_POST['action'] == 'Delete')
  {
    include '/usr/src/_includes/db_admin.inc.php';

    include $path . 'webadmin/talks/delete_talk.inc.php';

    header('Location: .');
    exit();
  }

  // Display the list 
  include '/usr/src/_includes/db.inc.php';

  $pageTitle = 'Manage Mathematics Seminars';
  $msg = '';
  $talk_category_id = 6;



  include $path . 'webadmin/talks/list_talks.inc.php';








