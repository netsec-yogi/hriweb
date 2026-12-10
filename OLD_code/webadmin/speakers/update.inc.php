<?php 
	try
  {
    //update speakers table
     $sql = 'UPDATE speakers SET 
            first_name  = :first_name,
            first_name_hi  = :first_name_hi,
            middle_name = :middle_name,
            middle_name_hi = :middle_name_hi,
            last_name   = :last_name, 
            last_name_hi   = :last_name_hi, 
            uploaded_by = :uploaded_by
            WHERE speaker_id = :speaker_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':speaker_id', $speaker_id);
    $s->bindValue(':first_name', $first_name);
    $s->bindValue(':first_name_hi', $first_name_hi);
    $s->bindValue(':middle_name', $middle_name);
    $s->bindValue(':middle_name_hi', $middle_name_hi);
    $s->bindValue(':last_name', $last_name);
    $s->bindValue(':last_name_hi', $last_name_hi);
    $s->bindValue(':uploaded_by', $uploaded_by);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error updating the selected speaker\'s name.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
