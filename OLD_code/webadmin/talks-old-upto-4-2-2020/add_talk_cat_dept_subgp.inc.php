<?php 

	//add the data into talks_category_discipline_subgroups
  try 
  {
    $math_subgp_id = '';
    $phy_subgp_id = '';
    
    $s = insert_talk_category_dept_subgp($id, $talk_category_id, $discipline, $math_subgp_id, $phy_subgp_id, $subgp_id);
 
    foreach ($discipline as $discipline_id)
    {
      if ($subgp_id != '') 
      {
        foreach ($subgp_id as $value) 
        {
          $s->bindValue(':talk_id', $id);
          $s->bindValue(':talk_category_id', $talk_category_id);
          $s->bindValue(':math_subgp_id', $math_subgp_id);
          $s->bindValue(':phy_subgp_id', $phy_subgp_id);
          $s->bindValue(':discipline_id', $discipline_id);
          $s->bindValue(':subgp_id', $value);
        }
      } 
      else 
      {
        $s->bindValue(':talk_id', $id);
        $s->bindValue(':talk_category_id', $talk_category_id);
        $s->bindValue(':math_subgp_id', $math_subgp_id);
        $s->bindValue(':phy_subgp_id', $phy_subgp_id);
        $s->bindValue(':discipline_id', $discipline_id);
	$s->bindValue(':subgp_id', $subgp_id);
      }
    }

    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error adding new talk details to the talk category discipline subgroups link table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
 }
