<?php 
  //add the updated values (posted with form) as a new row
  /**
   * First check whether a row exists with the posted status.
   * If yes, then update, else add a new row
   * Currently, we can add only one affiliation to an alumnus/past member
   */
  try 
  {
    $sql = 'SELECT people_id, designation_id, discipline_id, start_date, till_date, 
                        start_year, till_year, current_status, current_desig_id, current_aff_id 
                FROM people_status 
                WHERE people_id = :people_id AND current_status = :current_status';

    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $id);
    $s->bindValue(':current_status', $mem_status);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching the row with the status entered.';
    include $path . '_includes/error.html.php';
    exit();
  }
  /*echo '<pre>'; 
  echo 'id: ' . $people_id . '<br>';
  echo 'mem_status_id: ' . $mem_status_id . '<br>designation: ';
  print_r($designation);
  echo '<br>discipline: ' ;
  print_r($discipline);
  echo '<br>subgroup: ';
  print_r($subgp);
  echo '<br>';
  echo 'email_adjunct_fac: ' . $email . '<br>';
  echo 'url_adjunct_fac: ' . $url_adjunct_fac . '<br>';
  echo 'start_year: ' . $start_year . '<br>';
  echo 'till_year: ' . $till_year . '<br>';
  echo 'mem_status: ' . $mem_status . '<br></pre>'; //exit();
*/
  if ($s->rowCount() > 0)
  {
    //update the values
    try
    {
      $sql = 'UPDATE people_status SET 
                designation_id = :designation_id,
                discipline_id = :discipline_id,
                subgp_id = :subgp_id,
                email_adjunct_fac = :email,
                url_adjunct_fac = :url_adjunct_fac,
                start_year = :start_year,
                till_year = :till_year,
                last_updated = NOW()
              WHERE people_id = :people_id AND current_status = :current_status' ;
      $s = $pdo->prepare($sql);

      if ($subgp != '') 
      {
        foreach ($subgp as $subgp_id) 
        {
          foreach ($designation as $designation_id)
          {
            foreach ($discipline as $discipline_id) 
            {
              $s->bindValue(':people_id', $id);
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
            $s->bindValue(':people_id', $id);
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
      $error = 'Error updating details in the link table.' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }
  }
  else 
  {
    // insert a new row into the link table 'people_status'
    $people_id = $id;
    include 'add_status_email_url.inc.php';
  }

  