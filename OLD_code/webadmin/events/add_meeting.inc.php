<?php 
	//add data into meetings table
	try
    {
      $sql = 'INSERT INTO meetings SET
          id = :id,
          meeting_name = :meeting_name,
          meeting_name_hi = :meeting_name_hi,
          start_date = :start_date,
          end_date = :end_date,
          cont_start_date = :cont_start_date, 
          cont_end_date = :cont_end_date,
          approx_time = :approx_time,
          meeting_url = :meeting_url,
          school_workshop_conf_meeting = :school_workshop_conf_meeting,
          national_international = :national_international,
          description = :description, 
          last_updated = NOW()';
      $s = $pdo->prepare($sql);
      $s->bindValue(':id', $id);
      $s->bindValue(':meeting_name', $meeting_name);
      $s->bindValue(':meeting_name_hi', $meeting_name_hi);
      $s->bindValue(':start_date', $start_date);
      $s->bindValue(':end_date', $end_date);
      $s->bindValue(':cont_start_date', $cont_start_date);
      $s->bindValue(':cont_end_date', $cont_end_date);
      $s->bindValue(':approx_time', $approx_time);
      $s->bindValue(':meeting_url', $meeting_url); 
      $s->bindValue(':school_workshop_conf_meeting', $school_workshop_conf_meeting);
      // $s->bindValue(':national_international', $_POST['national_international']);
      
       if ($national_international == 'int') 
        { 
          $s->bindValue(':national_international', 'int'); 
        } else { 
          $s->bindValue(':national_international', 'nat');
        }

      $s->bindValue(':description', $description);

      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in meetings table.';
      include $path . '_includes/error.html.php';
      exit();
    }
