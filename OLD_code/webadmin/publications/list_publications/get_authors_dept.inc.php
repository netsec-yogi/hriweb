<?php
	//get the list of collaborators from HRI
	try 
	{
		$s = get_authors_hri($publication_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the list of collaborators from HRI.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
	}

	foreach ($s as $row) 
	{
		$selectedAuthor_hri[] = $row['author_hri'];
	}

	//build the list of collaborators from HRI
  try 
  {
    $s = get_academic_members();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching list of authors from HRI.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row) 
  {
    $names[] = array(
      'id' => $row['id'], 
      'author_hri' => $row['author_hri'], 
      'selected' => in_array($row['author_hri'], $selectedAuthor_hri));
  }
	
	
	//fetch the list of other collaborators and discipline
    try 
    {
      $s = get_pub_author_dept($publication_id);
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching the list of other collaborators.' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
    foreach ($s as $row) 
    {
     	$other_authors = $row['author_others'];
     	$author_belong_hri = $row['author_belong_hri'];
      $selectedDisciplines[] = $row['discipline_id'];
    }
  
  // Build the list of disciplines/departments
  try
  {
    $s= get_discipline();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of disciplines/departments.';
    include 'error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $depts[] = array(
        'discipline_id' => $row['discipline_id'],
        'discipline_name' => $row['discipline_name'],
        'selected' => in_array($row['discipline_id'], $selectedDisciplines));
  }
