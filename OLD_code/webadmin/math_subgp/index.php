<?php

  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include '/webadmin/login.html.php'; 
    exit();
  }

  //Only Account Adminstrator
  if (!userHasRole('Account Administrator'))
  {
    $error = 'Only Account Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /** to add a new discipline */

  if (isset($_GET['add']))
  {
    $pageTitle = 'New subgroup in mathematics';
    $action = 'addform';
    $subgp_name = ''; 
    $short_name = '';
    $id = '';
    $button = 'Add';

    include '/usr/src/_includes/db.inc.php';

    // Build the list of names of subgroups in mathematics
    try
    {
      $result = $pdo->query('SELECT id, subgp_name, short_name FROM math_subgps');
    }
    catch (PDOException $e)
    {
      $error = "Error fetching list of subgroups in mathematics.";
      include $path . '_includes/error.html.php';
      exit();
    }

    foreach ($result as $row)
    {
      $math_subgp[] = array(
          'id' => $row['id'],
          'subgp_name' => $row['subgp_name'], 
          'short_name' => $row['short_name']);
    }

    include 'form.html.php';
    exit();
  }

  //adding the new math subgroup name

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    //math subgroup name
    if (trim($_POST['subgp_name']) == '')
    {
      $error = 'You can\'t leave the field of math subgroup name empty.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

    //Add new subgroup in mathematics
    try
    {
      $sql = 'INSERT INTO math_subgps SET
          id = :id,
          subgp_name = :subgp_name, 
          short_name = :short_name';
      $s = $pdo->prepare($sql);
      $s->bindValue(':id', $_POST['id']);
      $s->bindValue(':subgp_name', $_POST['subgp_name']);
      $s->bindValue(':short_name', $_POST['short_name']);
      
      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in math_subgps table.';
      include $apth . '_includes/error.html.php';
      exit();
    }

    header('Location: .');
    exit();
  }

  //to edit/update the existing subgroup in math

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    try
    {
      $sql = "SELECT id, subgp_name, short_name
            FROM math_subgps  
            WHERE id = :id";
      $s = $pdo->prepare($sql);
      $s->bindValue(':id', $_POST['id']);
      $s->execute();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching the desired subgroup name.';
      include $path . '_includes/error.html.php';
      exit();
    }

    $row = $s->fetch();

    $pageTitle = 'Edit subgroup in mathematics';
    $action = 'editform';
    $subgp_name = $row['subgp_name'];
    $short_name = $row['short_name'];
    $id = $row['id'];
    $button = 'Update';
    
    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db_admin.inc.php';

     if (trim($_POST['subgp_name']) == '')
    {
      $error = 'You can\'t leave the field of math subgroup name empty.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

    try
    {
      //update math_subgps table
       $sql = 'UPDATE math_subgps SET 
          subgp_name = :subgp_name, 
          short_name = :short_name,
          id = :id 
          WHERE id = :id';
      $s = $pdo->prepare($sql);

      $s->bindValue(':id', $_POST['id']);
      $s->bindValue(':subgp_name', $_POST['subgp_name']); 
      $s->bindValue(':short_name', $_POST['short_name']);
      $s->execute(); 
    }
    catch (PDOException $e)
    {
      $error = 'Error updating math_subgps table.';
      include $path . '_includes/error.html.php';
      exit();
    }

    header('Location: .');
    exit();
  }


  // Display the list of subgroup names in math
  include '/usr/src/_includes/db.inc.php';

  try
  {
    $result = $pdo->query("SELECT id, subgp_name, short_name
            FROM math_subgps WHERE id != 0 ORDER BY subgp_name ASC"); 
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching data from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($result as $row)
  {
    $math_subgps[] = array(
      'id'         => $row['id'], 
      'subgp_name' => $row['subgp_name'], 
      'short_name' => $row['short_name']);
  }

  include 'math_subgp.html.php'; 

?>
