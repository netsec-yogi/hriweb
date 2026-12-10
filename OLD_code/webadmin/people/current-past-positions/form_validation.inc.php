<?php  
  if (isset($_POST)) 
	{
		$id 						= html(trim($_POST['id'])); 
		$designation_id = html(trim($_POST['designation']));
		$start_date			= html(trim($_POST['start_date']));
		if (isset($_POST['till_date']) and $_POST['till_date'] != '') 
		{
				$till_date	= html(trim($_POST['till_date']));
		}
		else 
		{
			$till_date 		= '';
		}
		$mem_status 		= html(trim($_POST['mem_status'])); 

		//designation
    if ($designation_id == '')
    {
      $error = 'You must choose a designation.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

		// start_date
    if ($start_date == '') 
    {
    	$error = '"Date From" is mandatory.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();	
    }

    // till_date
    $today = date('Y-m-d');
    if ($till_date != '' AND $till_date > $today) 
    {
      $error = 'Check the "Date To" field. 
        You are NOT allowed to choose a future date. 
        Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }
    if ($till_date != '' AND ($till_date < $start_date)) 
    {
    	$error = 'Check the "Date From" and "Date To" fields. 
    		There seems to be some error. 
    		Click &lsquo;back&rsquo; and try again.';
    	include $path . '_includes/error.html.php';
    	exit();
    }
		
    //discipline
    if ($_POST['discipline'] == '')
    {
      $error = 'Choose the discipline of this member.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }
    else 
    {
      $discipline = $_POST['discipline'];
    }

    // check sub group
		if (isset($_POST['subgp']) AND $_POST['subgp'] != '') 
		{
			$subgp = $_POST['subgp'];
		}
		else { $subgp = ''; }

    //Current status of the member
    if ($mem_status == '')
    {
      $error = "Choose the status for this designation. 
              Click &lsquo;back&rsquo; and try again.";
      include $path . '_includes/error.html.php';
      exit();
    }

	}