<?php 
	// Build the list of disciplines/departments
    try
    {
      $s = get_discipline();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching list of disciplines/departments.';
      include 'error.html.php';
      exit();
    }

    if (isset($selectedDisciplines) and $selectedDisciplines != '') 
    {
    	foreach ($s as $row)
	    {
	    	$depts[] = array(
	          'discipline_id' => $row['discipline_id'],
	          'discipline_name' => $row['discipline_name'],
	     	    'selected' => in_array($row['discipline_id'], $selectedDisciplines));
    	}
    }
    else 
    {
    	foreach ($s as $row)
	    {
	      $depts[] = array(
	        'discipline_id' => $row['discipline_id'], 
	        'discipline_name' => $row['discipline_name'],
	        'selected' => FALSE);
	    }	
    }

    // Build the list of subgroups
    try
    {
	$s = get_all_subgps();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching list of subgroups.';
      include '../error.html.php';
      exit();
    }

    if (isset($selectedSubgps) and $selectedSubgps != '') 
    {
    	foreach ($s as $row)
	    {
	    	$subgps[] = array(
	          'subgp_id' => $row['id'],
	          'subgp_name' => $row['subgp_name'],
	          'selected' => in_array($subgp_id, $selectedSubgps));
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
    
