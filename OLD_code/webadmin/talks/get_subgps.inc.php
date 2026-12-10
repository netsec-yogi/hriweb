<?php 
	//get the subgroups of this talk
	try 
  {
    $sql = 'SELECT talk_category_discipline_subgps.subgp_id 
            FROM talk_category_discipline_subgps 
            WHERE talk_id = :id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $id);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching selected dept.';
    include '../error.html.php';
    exit();
  }
  
  if($s->rowCount() > 0)
  {
    foreach ($s as $row)
    {
      $selectedSubgps[] = $row['subgp_id'];
    }
  }

  include '../../../get_subgps.inc.php';
  //build the list of subgroups with the selected ones marked as selected
  try
  {
    $s = get_subgps();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of subgroups.';
    include '../error.html.php';
    exit();
  }

  if (isset($selectedSubgps))
  {
    foreach ($s as $row)
    {
      $subgps[] = array(
          'subgp_id' => $row['id'],
          'subgp_name' => $row['subgp_name'],
          'selected' => in_array($row['id'], $selectedSubgps));
    }
  }
  //get the subgroups of this talk
  else 
  {  
    foreach ($s as $row)
    {
      $subgps[] = array(
          'subgp_id' => $row['id'],
          'subgp_name' => $row['subgp_name'], 
          'selected' => FALSE);
    }
  }  