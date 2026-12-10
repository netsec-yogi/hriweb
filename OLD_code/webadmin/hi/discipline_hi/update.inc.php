<?php 
  try
  {
    //update discipline table
     $sql = 'UPDATE discipline SET 
        discipline_name_hi= :discipline_name_hi 
        WHERE discipline_id = :discipline_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':discipline_id', $discipline_id);
    $s->bindValue(':discipline_name_hi', $discipline_name_hi);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error translating/updating discipline names in hindi.';
    include $path . '_includes/error.html.php';
    exit();
  }
