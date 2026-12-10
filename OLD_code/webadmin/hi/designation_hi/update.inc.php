<?php 
  try
  {
    //update designation table
     $sql = 'UPDATE designation SET 
        designation_name_hi= :designation_name_hi 
        WHERE designation_id = :designation_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':designation_id', $designation_id);
    $s->bindValue(':designation_name_hi', $designation_name_hi);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error translating/updating designation names in hindi.';
    include $path . '_includes/error.html.php';
    exit();
  }
