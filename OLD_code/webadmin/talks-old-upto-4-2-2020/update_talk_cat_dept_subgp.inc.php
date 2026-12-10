<?php 
 /** 
  * Remove all existing entries for the member from the 
  * 'talk_category_discipline_subgps' table before INSERTing the 
  * updated entries in the form.
  */
 
  //Delete entry from the talk_category_discipline_subgps table
  try 
  {
    $s = delete_talk_category_discipline_subgp($id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error deleting absolete entries from the link table. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  //insert the updated values
  if (isset($_POST['discipline'])) 
  {
    try 
    {
      $talk_id = $_POST['id'];
      $talk_category_id = $_POST['talk_category_id'];
      $discipline_id = $_POST['discipline'];
      $math_subgp_id = '';
      $phy_subgp_id = ''; 
      
      if (isset($_POST['subgp'])) { $subgp_id = $_POST['subgp']; } 
      else { $subgp_id = ''; }
      
      $s = insert_talk_category_dept_subgp($talk_id, $talk_category_id, $discipline_id, $math_subgp_id, $phy_subgp_id, $subgp_id);

      $s->bindValue(':talk_id', $talk_id);
      $s->bindValue(':talk_category_id', $talk_category_id);
      $s->bindValue(':math_subgp_id', $math_subgp_id);
      $s->bindValue(':phy_subgp_id', $phy_subgp_id);

      foreach ($_POST['discipline'] as $discipline_id) 
      {
        $s->bindValue(':discipline_id', $discipline_id);
        if ($subgp_id != '') 
        {
          foreach ($subgp_id as $value) 
          {
            $s->bindValue(':subgp_id', $value);
          }
        }
      }

      if ($subgp_id == '') { $s ->bindValue(':subgp_id', $subgp_id); }
      $s->execute();
  	}
  	catch (PDOException $e) 
    {
      $error = 'Error adding the edited talk details to the talk category discipline subgroups link table. ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    } 
  }
