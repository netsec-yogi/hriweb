<?php 
  // Build the list of disciplines/departments
  include 'dept.inc.php';

  foreach ($s as $row)
  {
    $depts[] = array(
      'discipline_id' => $row['discipline_id'], 
      'discipline_name' => $row['discipline_name'],
      'selected' => FALSE);
  }

  //Build the list of subgroups
  include 'subgps.inc.php';

  foreach ($s as $row) 
  {
    $subgps[] = array(
      'subgp_id' => $row['id'], 
      'subgp_name' => $row['subgp_name'],
      'selected' => FALSE);
  }

  // Build the list of designations
  include 'designations.inc.php';

  foreach ($s as $row)
  {
    $desigs[] = array(
        'designation_id' => $row['designation_id'],
        'designation_name' => $row['designation_name'],
        'selected' => FALSE);
  }

  // Build the list of member status
  include 'mem_status.inc.php';

  foreach ($s as $row)
  {
    $state[] = array(
        'mem_status_id' => $row['mem_status_id'],
        'present_status' => $row['present_status'],
        'selected' => FALSE);
  }
  
