<?php 
  // echo '<pre>'; print_r($_POST); echo '</pre>';
	//validate
  if (isset($_POST))
  {
    $id               = html(trim($_POST['id'])); 
    $first_name       = html(trim($_POST['first_name'])); 
    $middle_name      = html(trim($_POST['middle_name'])); 
    $last_name        = html(trim($_POST['last_name'])); 
    $gender           = html(trim($_POST['gender'])); 
    $email            = html(trim($_POST['email']));
    $url_adjunct_fac  = html(trim($_POST['url_adjunct_fac']));  
    $mem_status_id    = html(trim($_POST['mem_status_id']));  

    if (!isset($_POST['start_year'])) 
    {
      $start_year = '';
    }
    else 
    {
      $start_year     = html(trim($_POST['start_year']));
    }
    
    if (!isset($_POST['till_year'])) 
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
    $designation = array('0' => 41, ); //All the adjunct faculty will be given this designation whereas their original designation will be updated with "Manage Current affiliation"

    //discipline
    if ($_POST['discipline'] == '')
    {
      $error = 'Choose the discipline of this member (during his tenure at HRI).
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }
    else { $discipline = $_POST['discipline']; }

    // subgroup
    if (!isset($_POST['subgp'])) 
    {
      $subgp = '';
    }
    else { $subgp = $_POST['subgp']; }

    // research area
    if (!isset($_POST['research_area'])) 
    {
      $research_area = '';
    }
    else 
    {
      $research_area = html(trim($_POST['research_area']));
    } 

    // interest area
    if (!isset($_POST['interest_area'])) 
    {
      $interest_area = '';
    }
    else 
    {
      $interest_area = html(trim($_POST['interest_area']));
    } 
	
  	//Current status of the member
    if ($_POST['mem_status'] == '')
    {
      $error = "Choose the current status of this member's association with HRI. 
              Click &lsquo;back&rsquo; and try again.";
      include $path . '_includes/error.html.php';
      exit();
    }
    else { $mem_status = html(trim($_POST['mem_status'])); }
  }
