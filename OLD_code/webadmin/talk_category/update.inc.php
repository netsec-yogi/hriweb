<?php 
	try
  {
    //update talk_category table
     $sql = 'UPDATE talk_category SET 
        talk_category_name = :talk_category_name, 
        talk_category_name_hi = :talk_category_name_hi, 
        talk_category_id = :talk_category_id 
        WHERE talk_category_id = :talk_category_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':talk_category_id', $talk_category_id);
    $s->bindValue(':talk_category_name', $talk_category_name);
    $s->bindValue(':talk_category_name_hi', $talk_category_name_hi);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error updating talk category.';
    include $path . '_includes/error.html.php';
    exit();
  }
