<?php 
	//display the affiliation details
  try
  {
    $aff_id = html(trim($_POST['aff_id']));
    $s = edit_affiliation($aff_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired affiliation name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $aff_id       = $row['aff_id'];
  $aff_name     = $row['aff_name'];
  $aff_name_hi     = $row['aff_name_hi'];
  $place        = $row['place'];
  $place_hi        = $row['place_hi'];
  $country      = $row['country'];
  $country_hi      = $row['country_hi'];
  $aff_acronym  = $row['aff_acronym'];
  $aff_acronym_hi  = $row['aff_acronym_hi'];
  
 
