<?php

  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/_functions.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '/webadmin/login.html.php'; 
    exit();
  }
  //Check the role of the user
  if (!userHasRole('Neutrino Editor'))
  {
    $error = 'Sorry, you do not have permission to accesss this page. ';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new event */

  if (isset($_GET['add']))
  {
    $pageTitle = 'New Event';
    $action = 'addform';
    $meeting_name = '';
    $start_date = '';
    $end_date = '';
    $cont_start_date = '';
    $cont_end_date = ''; 
    $approx_time = '';
    $meeting_url = '';
    $school_workshop_conf_meeting = '';
    $national_international = '';
    $discipline_id = ''; 
    $math_subgp_id = '';
    $phys_subgp_id = '';
    $description = '';
    $id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    //build the list of depts and subgroups
    include '../display_dept_subgp.inc.php';

    include '../get_category.inc.php';

    include '../form.html.php';
    exit();
  }

  //adding the details of the new event

  if (isset($_GET['addform']))
  {
    
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include '../form_validation.inc.php';

    //add data into meetings table
    include '../add_meeting.inc.php';

    $meeting_id = $pdo->lastInsertId();
    
    //insert into the link table meetings_discipline_subgp
    if (isset($_POST['discipline']))
    {
      include '../add_meetings_discipline_link.inc.php';
    }

    header('Location: .');
    exit();
  }

  //to edit/update the details of the existing event

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    //fetch the event
    include '../get_meeting.inc.php';

    $pageTitle = 'Edit Details';
    $action = 'editform';
    
    $button = 'Update Details';
    
    //build selected depts/subgroups of this event
    include '../get_dept_subgp.inc.php';
    include '../display_dept_subgp.inc.php';


    //get the option from the set of school/workshop/conf/meeting
    try 
    {
      $s = get_meeting_category();
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching list of SET field' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
    
    foreach ($s as $row) 
    {
      $setlists[] = array('COLUMN_TYPE' => $row['COLUMN_TYPE']);
    }
    
    //spilitting each field 
    foreach ($setlists as $setitem) 
    {
        $setlist = explode(",", str_replace("'", "", substr($setitem['COLUMN_TYPE'], 5, strlen($setitem['COLUMN_TYPE']))));
    }
    
    //build the list of enum field
    try 
    {
      $s = get_nat_int();
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching list of ENUM field' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
    
    foreach ($s as $row) 
    {
      $enumlists[] = array('COLUMN_TYPE' => $row['COLUMN_TYPE'], );
    }
    //spilitting each field 
    foreach ($enumlists as $item) 
    {
        $enumlists = explode(",", str_replace("'", "", substr($item['COLUMN_TYPE'], 5, strlen($item['COLUMN_TYPE'])-7)));
    }

    include '../form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';
    //form_validation
    include '../form_validation.inc.php';

    //update meetings table
    include '../update_meetings.inc.php';
    
    //$meeting_id = $pdo->lastInsertId();
    $meeting_id = $id;
    
    /** 
    * Remove all existing entries for the member from the 
    * 'meetings_discipline_subgp' table before INSERTing the 
    * updated entries in the form.
    */

    if (isset($_POST['discipline']))
    {
      include '../update_meetings_discipline_link.inc.php'; 
    }

    header('Location: .');
    exit();
  }

  //Delete the event
  if (isset($_POST['action']) and $_POST['action'] == 'Delete') 
  {
    include '/usr/src/_includes/db_admin.inc.php';
    //Delete entries from the link table
    include './delete_meetings.inc.php';

    header('Location: .');
    exit();
  }


  // Display the list of events
  include '/usr/src/_includes/db.inc.php';

  // include 'display_dept_subgp.inc.php';
  $subgp_id = 9;
  include '../display_meetings_dept_subgps.inc.php';


