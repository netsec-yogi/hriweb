<?php 
  //fetach the designation to be translated/edited
   try
  {
  	$designation_id = html(trim($_POST['designation_id']));

    $s = get_designation_en_hi($designation_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired designation name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $designation_id = $row['designation_id'];
  $designation_name = $row['designation_name'];
  $designation_name_hi = $row['designation_name_hi'];
  
