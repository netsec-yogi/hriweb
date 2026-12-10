<?php 
	//update pub_authors_link table
    /**
      * Removing the existing entry of the publication for this particular author  
      * in the 'pub_authors_link' table before INSERTing the 
      * updated values.
    **/
    try
    {
      $sql = 'DELETE FROM pub_authors_link 
              WHERE publication_id = :publication_id';
      $s = $pdo->prepare($sql);
      $s->bindValue(':publication_id', $publication_id);
      $s->execute();
    }
    catch (PDOException $e) 
    {
      $error = 'Error deleting the obsolete entries from the pub_authors_link table. ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
    /**
      * INSERT the submitted details
    **/
    try 
    {
      $sql = 'INSERT INTO pub_authors_link SET 
              publication_id = :publication_id, 
              author_hri = :author_hri, 
              author_others = :author_others, 
              author_belong_hri = :author_belong_hri, 
              Top5 = :Top5,
              discipline_id = :discipline_id';
      $s = $pdo->prepare($sql); 

      foreach ($_POST['author_hri'] as $author_hri) 
      {
        foreach ($_POST['discipline'] as $discipline_id) 
        {
          $s->bindValue(':publication_id', $publication_id);
          $s->bindValue(':author_hri', $author_hri);
          $s->bindValue('author_others', $author_others);
          $s->bindValue(':author_belong_hri', $author_belong_hri);
          $s->bindValue(':Top5', $Top5);
          $s->bindValue('discipline_id', $discipline_id);
          $s->execute();
        }
      }

    }
    catch (PDOException $e) 
    {
      $error = 'Error updating pub_authors_link table. ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }

    include 'update_last_modified.inc.php';

    $msg = '';
    $success = 'Updated Successfully!';

    //split the author_id(s) into separate ones using preg_spilit() and save 
    $authorid = preg_split("/[\s,]+/", $author_hri);
    foreach ($authorid as $key => $value) 
    {
      if ($_POST['id'] == $value) { $_POST['id'] = $value; }
    } 
    $id = $_POST['id'];
