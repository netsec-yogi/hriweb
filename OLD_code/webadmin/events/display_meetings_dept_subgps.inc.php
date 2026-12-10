<?php 
	try
	{
		$s = get_meetings_subgp($subgp_id);
	}
	catch (PDOException $e)
  {
    $error = 'Error fetching events from the database!';
    include 'error.html.php';
    exit();
  }

  if($s->rowCount() > 0)
	{
		foreach ($s as $row)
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
	}
	else 
	{
		include 'meetings_new.html.php';
	}

