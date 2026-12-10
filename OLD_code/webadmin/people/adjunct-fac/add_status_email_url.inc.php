<?php 
  //insert into the link table 'people_status'
  try 
  {
    $sql = 'INSERT INTO people_status SET 
      people_id = :people_id,
      designation_id = :designation_id, 
      discipline_id = :discipline_id,
      subgp_id = :subgp_id,
      email_adjunct_fac = :email,
      url_adjunct_fac = :url_adjunct_fac,
      start_year = :start_year,
      till_year = :till_year,
      current_status = :current_status, 
      last_updated = NOW()';

    $s = $pdo->prepare($sql);

    if ($subgp != '')
    {
      foreach ($designation as $designation_id) 
      {
        foreach ($discipline as $discipline_id) 
        {
          foreach ($subgp as $subgp_id) 
          {
            $s->bindValue(':people_id', $people_id); 
            $s->bindValue(':designation_id', $designation_id);
            $s->bindValue(':discipline_id', $discipline_id);
            $s->bindValue(':subgp_id', $subgp_id);
            $s->bindValue(':email', $email);
            $s->bindValue(':url_adjunct_fac', $url_adjunct_fac);
            $s->bindValue(':start_year', $start_year);
            $s->bindValue(':till_year', $till_year);
            $s->bindValue(':current_status', $mem_status);
            $s->execute();
          }
        }
      }
    }
    else 
    {
      foreach ($designation as $designation_id) 
      {
        foreach ($discipline as $discipline_id) 
        {
          $s->bindValue(':people_id', $people_id); 
          $s->bindValue(':designation_id', $designation_id);
          $s->bindValue(':discipline_id', $discipline_id);
          $s->bindValue(':subgp_id', $subgp);
          $s->bindValue(':email', $email);
          $s->bindValue(':url_adjunct_fac', $url_adjunct_fac);
          $s->bindValue(':start_year', $start_year);
          $s->bindValue(':till_year', $till_year);
          $s->bindValue(':current_status', $mem_status);
          $s->execute();
        }
      }
    }
    
  }
  catch (PDOException $e) 
  {
    $error = 'Error adding details in the link table.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

