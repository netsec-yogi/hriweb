<?php 
	try
  {
    //update designation table
     $sql = 'UPDATE designation SET 
        designation_parent = :designation_parent,  
        designation_name = :designation_name 
        WHERE designation_id = :designation_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':designation_id', $designation_id);
    $s->bindValue(':designation_parent', $designation_parent);
    $s->bindValue(':designation_name', $designation_name);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error updating designation.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }
