<?php  
mysql_query('SET character_set_results=utf8');
	//fetch an event to edit
	try
  {
    $meeting_id = html(trim($_POST['id']));
   
    $s = edit_event($meeting_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching details of events.';
    include $apth . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $meeting_name = $row['meeting_name']; 
  $meeting_name_hi = $row['meeting_name_hi']; 
  $start_date = $row['start_date'];
  $end_date = $row['end_date']; 
  $cont_start_date = $row['cont_start_date'];
  $cont_end_date = $row['cont_end_date']; 
  $approx_time = $row['approx_time'];
  $meeting_url = $row['meeting_url'];
  $school_workshop_conf_meeting = $row['school_workshop_conf_meeting'];
  $description = $row['description']; 
  $discipline_id = $row['discipline_id'];
  $math_subgp_id = $row['math_subgp_id'];
  $phy_subgp_id = $row['phy_subgp_id'];
  $subgp_id = $row['subgp_id'];

  if ($row['national_international'] == 'int') { $national_international = 'int'; }
    else { $national_international = 'nat'; }

  $id = $row['id'];
