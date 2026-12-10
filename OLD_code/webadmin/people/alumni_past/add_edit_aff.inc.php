<?php  
  // get the current affiliation anddesignation for the member
  try 
  {
    $people_id = html(trim($_POST['id']));
    $s = get_current_aff_desig($people_id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error building the list of current designations and affiliations.';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row) 
  {
    if ($row['current_desig_id'] != '') { $selectedDesignations[] = $row['current_desig_id']; }
    if ($row['current_aff_id'] != '') { $selectedAffiliations[] = $row['current_aff_id']; }
  }

  $row = $s->fetch();
  $selectedDesignation = $row['current_aff_id'];
  $selectedAffiliation = $row['current_aff_id'];


  //fetch the nem of the member to whom affiliation is to be added
  try 
  {
    $people_id = $_POST['id'];
    $s = get_current_aff($people_id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching other details of the selected member.';
    include $path . '_includes/error.html.php';
    exit();
  }
  $row = $s->fetch();
  $first_name = $row['first_name'];
  $middle_name = $row['middle_name'];
  $last_name = $row['last_name'];
  $mem_status = $row['mem_status'];
  $current_status = $row['current_status'];



  //build the list of current designations
  try 
  {
    $s = get_desig_alumni_visitors();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching list of designations.';
    include $path . '_includes/error.html.php';
    exit();
  }

  if (isset($selectedDesignations)) 
  {
    foreach ($s as $row) 
    {
      $desigs[] = array(
        'designation_id' => $row['designation_id'], 
        'designation_name' => $row['designation_name'], 
        //'selected' => TRUE);
        'selected' => in_array($row['designation_id'], $selectedDesignations));
    }
  }
  else 
  {
    foreach ($s as $row) 
    {
      $desigs[] = array(
        'designation_id' => $row['designation_id'], 
        'designation_name' => $row['designation_name'], 
        'selected' => FALSE);
    }
  }
  //build the list of affiliations
  try 
  {
    $s = get_affiliations();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching list of institutes.';
    include $path . '_includes/error.html.php';
    exit();
  }
  if (isset($selectedAffiliations)) 
  {
    foreach ($s as $row) 
    {
      $affiliations[] = array(
        'aff_id' => $row['aff_id'], 
        'affiliation_name' => $row['affiliation_name'], 
        'aff_acronym' => $row['aff_acronym'],
        //'selected' => TRUE);
        'selected' => in_array($row['aff_id'], $selectedAffiliations));
    }
  }
  else 
  {
    foreach ($s as $row) 
    {
      $affiliations[] = array(
        'aff_id' => $row['aff_id'], 
        'affiliation_name' => $row['affiliation_name'], 
        'aff_acronym' => $row['aff_acronym'],
        'selected' => FALSE);
    }  
  }

  
  
