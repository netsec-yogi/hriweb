<?php 
	//Add new affiliation
    try
    {
      $sql = 'INSERT INTO affiliation SET
	          aff_id = :aff_id,
	          aff_name = :aff_name,
	          aff_name_hi = :aff_name_hi,
                place = :place, 
                place_hi = :place_hi, 
                country = :country,
                country_hi = :country_hi,
                aff_acronym = :aff_acronym, 
                aff_acronym_hi = :aff_acronym_hi, 
                uploaded_by = :uploaded_by';
      $s = $pdo->prepare($sql);
      $s->bindValue(':aff_id', $aff_id);
      $s->bindValue(':aff_name', $aff_name);
      $s->bindValue(':aff_name_hi', $aff_name_hi);
      $s->bindValue(':place', $place);
      $s->bindValue(':place_hi', $place_hi);
      $s->bindValue(':country', $country);
      $s->bindValue(':country_hi', $country_hi);
      $s->bindValue(':aff_acronym', $aff_acronym);
      $s->bindValue(':aff_acronym_hi', $aff_acronym_hi);
      $s->bindValue(':uploaded_by', $uploaded_by);

      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in affiliation table.' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
