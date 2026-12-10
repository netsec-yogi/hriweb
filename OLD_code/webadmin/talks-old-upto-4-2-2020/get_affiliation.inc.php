<?php 
	//get the selected affiliation 
	try 
  {
    $talk_id = $id; 
    $s = get_affiliation($talk_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching selected affiliation(s). ' . $e->getMessage();
    include $path .  '_includes/error.html.php';
    exit();
  }

  if ($s->rowCount() > 0)
  {
    foreach ($s as $row) 
    {
      $selectedAffiliations[] = $row['aff_id'];
    }
  }

  //build the list of affiliation with the selected one marked as selected
  try 
  {
    $s = get_affiliations();
  }
  catch (PDOException $e) 
  {
    $error = 'Error building the list of affiliations. ' . $e->getMessage();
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
        'aff_acronym' => $row['aff_acronym']);
    }
  }