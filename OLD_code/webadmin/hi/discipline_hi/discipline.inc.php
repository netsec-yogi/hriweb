<?php 
  try
  {
    $s = get_all_discipline_en_hi(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $disciplines[] = array(
      'discipline_id' => $row['discipline_id'], 
      'discipline_name' => $row['discipline_name'], 
      'discipline_name_hi' => $row['discipline_name_hi']);
  }
