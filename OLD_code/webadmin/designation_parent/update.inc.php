<?php 
	try
  {
    //update designation table
     $sql = 'UPDATE designation_parent SET 
        parent_name = :parent_name, 
        parent_id = :parent_id 
        WHERE parent_id = :parent_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':parent_id', $parent_id);
    $s->bindValue(':parent_name', $parent_name);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error updating designation parent.';
    include $path . '_includes/error.html.php';
    exit();
  }