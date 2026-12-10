<?php 
	//get the discipline/department of the selected speaker
	try 
  {
    $sql = 'SELECT talk_category_discipline_subgps.discipline_id 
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
  if ($s->rowCount() > 0)
  {
    foreach ($s as $row)
    {
      $selectedDisciplines[] = $row['discipline_id'];
    }
  }

  //build the list of disciplines/departements with the selected one marked as selected
  try
  {
    $s = get_discipline();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of disciplines/departments.';
    include 'error.html.php';
    exit();
  }

  if (isset($selectedDisciplines)) 
  {
    foreach ($s as $row)
    {
      $depts[] = array(
        'discipline_id' => $row['discipline_id'], 
        'discipline_name' => $row['discipline_name'],
        'selected' => in_array($row['discipline_id'], $selectedDisciplines));
    }
  } 
  else 
  {
    foreach ($s as $row)
    {
      $depts[] = array(
        'discipline_id' => $row['discipline_id'], 
        'discipline_name' => $row['discipline_name'], 
        'selected' => FALSE);
    }
  }
