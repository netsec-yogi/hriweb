<?php 

	
  //validate
  if (isset($_POST))
  {
    $id             = html(trim($_POST['id'])); 
    $first_name     = html(trim($_POST['first_name'])); 
    $middle_name    = html(trim($_POST['middle_name'])); 
    $last_name      = html(trim($_POST['last_name'])); 
    $gender         = html(trim($_POST['gender'])); 

    if (!isset($_POST['start_year']) or trim($_POST['start_year']) == '') 
    {
      $start_year = '';
    }
    else 
    {
      $start_year     = html(trim($_POST['start_year']));
    }
    
    if (!isset($_POST['till_year']) or trim($_POST['till_year']) == '') 
    {
      $till_year = '';
    }
    else 
    {
      $till_year      = html(trim($_POST['till_year']));
    }

    $mem_status     = html(trim($_POST['mem_status'])); 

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
      $error = 'You must choose the designation for this member when he was at HRI.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

    //discipline
    if ($_POST['discipline'] == '')
    {
      $error = 'Choose the discipline of this member (during his tenure at HRI).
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
