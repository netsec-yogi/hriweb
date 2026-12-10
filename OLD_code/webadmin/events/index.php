<?php

  $path = '/var/www/htdocs/';
  include '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php';
  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/_functions.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';

  $email = '';
  //log in first!
  if (!userIsLoggedIn()) 
  {
    include $path . '/webadmin/login.html.php'; 
    exit();
  }

  //Check the role of the user
  if (!userHasRole('Events Admin'))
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
    $meeting_name_hi = '';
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
    include 'display_dept_subgp.inc.php';

    include 'get_category.inc.php';

    include 'form.html.php';
    exit();
  }

  //adding the details of the new event

  if (isset($_GET['addform']))
  {
    
    include '/usr/src/_includes/db.inc.php'; 

    //form validation
    include 'form_validation.inc.php';

    //add data into meetings table
    include 'add_meeting.inc.php';

    $meeting_id = $pdo->lastInsertId();
    
    //insert into the link table meetings_discipline_subgp
    if (isset($_POST['discipline']))
    {
      include 'add_meetings_discipline_link.inc.php';
    }

    header('Location: .');
    exit();
  }

  //to edit/update the details of the existing event

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    //fetch the event
    include 'get_meeting.inc.php';

    $pageTitle = 'Edit Details';
    $action = 'editform';
    
    $button = 'Update Details';
    
    //build selected depts/subgroups of this event
    include 'get_dept_subgp.inc.php';
    include 'display_dept_subgp.inc.php';

    //get the option from the set of school/workshop/conf/meeting
    include 'get_category.inc.php';

    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';

    //form_validation
    include 'form_validation.inc.php';

    //update meetings table
    include 'update_meetings.inc.php';
    
    //$meeting_id = $id;
    
    /** 
    * Remove all existing entries for the member from the 
    * 'meetings_discipline_subgp' table before INSERTing the 
    * updated entries in the form.
    */
    if (isset($_POST['discipline']))
    {
      include 'update_meetings_discipline_link.inc.php'; 
    }

    header('Location: .');
    exit();
  }

  //Delete the event
  if (isset($_POST['action']) and $_POST['action'] == 'Delete') 
  {
    include '/usr/src/_includes/db.inc.php';
    //Delete entries from the link table
    try 
    {
      $sql = "DELETE FROM `meetings_discipline_subgp` 
              WHERE `meeting_id` = :meeting_id";
      $s = $pdo->prepare($sql);
      $s->bindValue(':meeting_id', $_POST['id']);
      $s->execute();
    }
    catch (PDOException $e) 
    {
      $error = 'Error deleting entry from the link table.';
      include $path . '_includes/error.html.php';
      exit();
    }
    //Delete from meetings table
    try 
    {
      $sql = "DELETE FROM meetings WHERE id = :id";
      $s = $pdo->prepare($sql);
      $s->bindValue(':id', $_POST['id']);
      $s->execute();
    }
    catch (PDOException $e) 
    {
      $error = 'Error deleting selected event.';
      include $path . '_includes/error.html.php';
      exit();
    }

    header('Location: .');
    exit();
  }


  // Display the list of events
  include '/usr/src/_includes/db.inc.php';

  try
  {
    $result = $pdo->query("SELECT id, meeting_name, start_date, end_date, cont_start_date, cont_end_date, 
                approx_time, meeting_url, school_workshop_conf_meeting, national_international, description, 
                meetings_discipline_subgp.discipline_id, meetings_discipline_subgp.math_subgp_id, 
                meetings_discipline_subgp.phy_subgp_id, meetings_discipline_subgp.subgp_id, 
                meetings_discipline_subgp.subgp_id
            FROM meetings  
            LEFT JOIN meetings_discipline_subgp ON meetings.id = meetings_discipline_subgp.meeting_id
            ORDER BY meetings.start_date DESC"); 
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($result as $row)
  {
    $meetings[] = array(
      'id' => $row['id'], 
      'meeting_name' => $row['meeting_name'], 
      'start_date' => $row['start_date'], 'end_date' => $row['end_date'], 
      'cont_start_date' => $row['cont_start_date'], 'cont_end_date' => $row['cont_end_date'], 
      'approx_time' => $row['approx_time'], 'meeting_url' => $row['meeting_url'], 
      'school_workshop_conf_meeting' => $row['school_workshop_conf_meeting'], 
      'national_international' => $row['national_international'], 
      'description' => $row['description'], 
      'discipline_id' => $row['discipline_id'], 
      'math_subgp_id' => $row['math_subgp_id'], 
      'phy_subgp_id' => $row['phy_subgp_id'], 
      'subgp_id' => $row['subgp_id']);
  }

  include 'meetings.html.php'; 

