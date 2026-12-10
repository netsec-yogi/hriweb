<?php 
	try
	{
  	$s = get_all_events();
	}
	catch (PDOException $e)
  {
    $error = 'Error fetching events from the database!';
    include 'error.html.php';
    exit();
  }
	
	foreach ($s as $row)
  {
    $meetings[] = array(
      'id' => $row['id'], 
      'meeting_name' => $row['meeting_name'], 
      'meeting_name_hi' => $row['meeting_name_hi'], 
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

  /*if (userHasRole('Math Editor'))
  {
  	try
	  {
	  	$discipline_id = 1;
	  	$s = get_meetings_dept($discipline_id);
	  }
	  catch (PDOException $e)
	  {
	    $error = 'Error fetching math events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }
  elseif (userHasRole('Astro Editor')) 
  {
  	try
  	{
	  	$subgp_id = 6;
	  	$s = get_meetings_subgp($subgp_id);
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching astro events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }
  elseif (userHasRole('CondMat Editor')) 
  {
  	try
  	{
	  	$subgp_id = 7;
	  	$s = get_meetings_subgp($subgp_id);
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching condmat events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }

  elseif (userHasRole('Strings Editor'))) 
  {
  	try 
  	{
	  	$subgp_id = 8;
	  	$s = get_meetings_subgp($subgp_id);
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching strings events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }

  elseif (userHasRole('Neutrino Editor')) 
  {
  	try 
  	{
	  	$subgp_id = 9;
	  	$s = get_meetings_subgp($subgp_id);
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching neutrino events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }
  elseif (userHasRole('Pheno Editor')) 
  {
  	try
  	{
	  	$subgp_id = 10;
	  	$s = get_meetings_subgp($subgp_id);
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching pheno events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }
  elseif (userHasRole('QIC Editor')) 
  {
  	try
		{
	  	$subgp_id = 11;
	  	$s = get_meetings_subgp($subgp_id);
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching QIC events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }
  else
  {
  	try
		{
	  	$s = get_all_events();
  	}
  	catch (PDOException $e)
	  {
	    $error = 'Error fetching events from the database!';
	    include 'error.html.php';
	    exit();
	  }
	  include 'fetch_dept_subgps.inc.php';
  }*/

  

