<?php 
  //display upcoming Events

  try 
  {
	$s = upcoming_events();
  } 
  catch (PDOException $e)
  {
   	$error = 'Error fetching upcoming meetings: ';
		include $path . '_includes/error.html.php';
		exit();
  } 

  if ($s->rowCount() > 0) 
  {
  	foreach ($s as $row) 
  	{
  		$events[] = array(
  			'meeting_name' => $row['meetingname'], 
  			'start_date' => $row['startdate'], 
  			'end_date' => $row['enddate'], 
  			'cont_start_date' => $row['cont_startdate'], 
	        	'cont_end_date' => $row['cont_enddate'],
  			'meeting_url' => $row['meetingurl'],
			'description' => $row['descriptions']);
  	} 

  	include $path . 'events/events.html.php';
  }
  else 
  {
//    $msg = 'No conference/workshop scheduled in this month.';
    include 'no-events.html.php';
  }
?>
