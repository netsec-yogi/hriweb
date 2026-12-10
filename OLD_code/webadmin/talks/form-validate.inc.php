<?php  
  //id 
    $id = html(trim($_POST['id']));

  // talk category id
    $talk_category_id = html(trim($_POST['talk_category_id']));

	//talk title
    if (trim($_POST['talk_title']) != '') 
    {
      $talk_title = html(trim($_POST['talk_title']));
      $talk_title_hi = html(trim($_POST['talk_title_hi']));
    }
    else 
    {
      $error = 'Talk title is mandatory; don\'t try to leave simple white spaces here!
              Click &lsquo;back&rsquo; and try again.';
    include $path . '_includes/error.html.php';
    exit();
    }

    //speaker's name
    if ($_POST['speaker_name'] != 0) { $speaker_id = html(trim($_POST['speaker_name'])); }
    else 
    {
      $error = 'Select the name of the speaker. If you do not find the name in the dropdown, 
                <a href="{$path}webadmin/speakers/">click here</a> to add the speaker\'s name and come back.';
      include $path . '_includes/error.html.php';
      exit();
    }

    //speaker's affiliation
    if ($_POST['affiliation_name'] != 0) { $affiliation_name = $_POST['affiliation_name']; }
    else 
    {
      $error = 'Select the speaker\'s affiliation. If you do not find one in the dropdown, 
                <a href="{$path}webadmin/affiliations/">click here</a> to add the affiliation and come back.';
      include $path . '_includes/error.html.php';
      exit();
    }

    //discipline
    if ($_POST['discipline'] != '') { $discipline = $_POST['discipline']; }
    else 
    {
      $error = 'Choose the discipline for this event.
                Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error/error.html.php';
      exit();
    } 

    // subgroups
    if (isset($_POST['subgp']) and $_POST['subgp'] != '') 
    { 
      $subgp_id = $_POST['subgp']; 
    } 
    else { $subgp_id = ''; }

    // date or tentative year
    if ($_POST['day'] != '') { $day = html(trim($_POST['day'])); } 
    elseif (isset($_POST['tentative_year'])) { $tentative_year = html(trim($_POST['tentative_year'])); } 
    else 
    {
      $error = 'Either enter the date or the tentative year; both fields cannot be left blank.
                Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
    }
    
    //talk time
    if ($_POST['talk_time'] != '') { $talk_time = html(trim($_POST['talk_time'])); } 
    else { $talk_time = ''; }

    // tentative year
    if (!isset($_POST['talk_time']) and !isset($_POST['tentative_period'])) 
    {
      $tentative_period = html(trim($_POST['tentative_period']));
    }
    else 
    {
      $tentative_period = '';
    }

