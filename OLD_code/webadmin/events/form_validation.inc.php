<?php 
	// form validation
	if (isset($_POST))
	{
		$id 				= html(trim($_POST['id']));
		$meeting_name 			= html(trim($_POST['meeting_name']));
		$meeting_name_hi 		= html(trim($_POST['meeting_name_hi']));
		$start_date 			= html(trim($_POST['start_date']));
		$end_date 			= html(trim($_POST['end_date']));
		$cont_start_date 		= html(trim($_POST['cont_start_date']));
		$cont_end_date 			= html(trim($_POST['cont_end_date']));
		$approx_time 			= html(trim($_POST['approx_time']));
		$meeting_url 			= html(trim($_POST['meeting_url']));
		$school_workshop_conf_meeting 	= html(trim($_POST['school_workshop_conf_meeting']));
		$national_international		= html(trim($_POST['national_international']));
		$description 			= htmlpurifyout(trim($_POST['description']));
		$discipline			= $_POST['discipline'];
		
		// check sub group
		if (isset($_POST['subgp']) OR $_POST['subgp'] != '') 
		{
			$subgp = $_POST['subgp'];
		}
		else { $subgp = 0; }
		$math_subgp_id = '';
		$phy_subgp_id = '';

		//discipline
		if ($discipline == '')
    {
      $error = 'Choose the discipline for this event.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

    //name
    if ($meeting_name == '') 
    {
      $error = 'Name of the event is mandatory.
                Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

    //date or duration
    if ($start_date == '' && $end_date == '' &&  $approx_time == '') 
    {
      $error = 'You must enter either start and end dates or the duration for this event.
                Click &lsquo;back&rsquo; and try again.';
      include $path . '_path/error.html.php';
      exit();
    }
    
   //continuation date
   if ($cont_start_date = '0000-00-00') { echo ''; }
   if ($cont_end_date = '0000-00-00') { echo ''; }

    //Category
    if ($school_workshop_conf_meeting == '')
    {
      $error = "Choose category of this event. 
              Click &lsquo;back&rsquo; and try again.";
      include $path . '_includes/error.html.php';
      exit();
    }
	}
