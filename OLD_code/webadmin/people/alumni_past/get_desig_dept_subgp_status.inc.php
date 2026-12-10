<?php 
  //get the depts, subgroups and designations of this member
  try 
  {
    $people_id = $id;
    $s= get_dept_desig_subgp($people_id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching list of selected dept(s).';
    include $path . '_includes/error.html.php';
    exit();
  }
  foreach ($s as $row)
  {
    $selectedDisciplines[] = $row['discipline_id'];
    $selectedDesignations[] = $row['designation_id'];
    if ($row['subgp_id'] != '') { $selectedSubgps[] = $row['subgp_id']; }
  }

  // build the list of designations with selected ones marked as selected
  include $path . 'webadmin/people/designations.inc.php';

  foreach ($s as $row)
  {
    $desigs[] = array(
        'designation_id' => $row['designation_id'],
        'designation_name' => $row['designation_name'],
        'selected' => in_array($row['designation_id'], $selectedDesignations));
  }
  
 // Build the list of disciplines/departments with selected ones marked as selected
  include $path . 'webadmin/people/dept.inc.php';

  foreach ($s as $row)
  {
    $depts[] = array(
        'discipline_id' => $row['discipline_id'],
        'discipline_name' => $row['discipline_name'],
        'selected' => in_array($row['discipline_id'], $selectedDisciplines));
  }

  //Build the list of subgroups with selected ones marked as selected
  include $path . 'webadmin/people/subgps.inc.php';

  if (isset($selectedSubgps)) 
  {  
    foreach ($s as $row) 
    {
      $subgps[] = array(
        'subgp_id' => $row['id'], 
        'subgp_name' => $row['subgp_name'],
        'selected' => in_array($row['id'], $selectedSubgps));
    }
  } 
  else 
  {
    foreach ($s as $row) 
    {
      $subgps[] = array(
        'subgp_id' => $row['id'], 
        'subgp_name' => $row['subgp_name'],
        'selected' => FALSE);
    }
  }

  // Build the list of member status with the selected one marked as selected
  include $path . 'webadmin/people/mem_status.inc.php';

  foreach ($s as $row)
  {
    $state[] = array(
        'mem_status_id' => $row['mem_status_id'],
        'present_status' => $row['present_status'],
        'selected' => TRUE);
  }
  
