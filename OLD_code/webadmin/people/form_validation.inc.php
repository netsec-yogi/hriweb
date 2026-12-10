<?php  
	if (isset($_POST)) 
	{
		$id 			= html(trim($_POST['id'])); 
		$first_name 		= html(trim($_POST['first_name'])); 
		$middle_name 		= html(trim($_POST['middle_name'])); 
		$last_name 		= html(trim($_POST['last_name'])); 
		$gender 		= html(trim($_POST['gender'])); 
		$email 			= html(trim($_POST['email'])); 
		$email2 		= html(trim($_POST['email2'])); 
		$room_no 		= html(trim($_POST['room_no'])); 
		$fax 			= html(trim($_POST['fax'])); 
		$phone_off1 		= html(trim($_POST['phone_off1'])); 
		$phone_off2 		= html(trim($_POST['phone_off2'])); 
		$phone_res1 		= html(trim($_POST['phone_res1'])); 
		$phone_res2 		= html(trim($_POST['phone_res2'])); 
		$research_area 	= html(trim($_POST['research_area'])); 
		$interest_area 	= html(trim($_POST['interest_area'])); 
		$mem_status 		= html(trim($_POST['mem_status'])); 

	    //last name
	    if ($last_name == '')
	    {
	      $error = 'Last name is mandatory.
	          Click &lsquo;back&rsquo; and try again.';
	      include $path . '_includes/error.html.php';
	      exit();
	    }

	    //designation
	    if ($_POST['designation'] == '')
	    {
	      $error = 'You must choose the designation of this member.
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

	    //Current status of the member
	    if ($mem_status == '')
	    {
	      $error = "Choose the current status of this member's association with HRI. 
	              Click &lsquo;back&rsquo; and try again.";
	      include $path . '_includes/error.html.php';
	      exit();
	    }

	}
