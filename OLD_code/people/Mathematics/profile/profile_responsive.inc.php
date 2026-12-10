<?php 

 /* if (isset($_GET['email']))  
  {  
    $email = $_GET['email']; */ 
  
  if (!empty($email) || isset($email) != '-')
  {
   
    $pagetitle = 'Profile of ' . $email;
    $path = '/var/www/htdocs/';

    include_once '/usr/src/_includes/db.inc.php';
    include '/usr/src/_includes/magicquotes.inc.php';
    include_once '/usr/src/_includes/helpers.inc.php'; 
    include_once '/usr/src/_includes/functions.inc.php';

    //first check whether the requested email exists 
    try 
    {
      $s = get_academic_member($email);
      $count = $s->rowCount();
    }
    catch (PDOException $e) 
    {
      $error = 'Error counting details from the database: ' . $e->getMessage();
      include $path . '_includes/error.html.php';
      exit();
    }

    if ($s->rowCount() != 1) 
    {
      //display custom 404 page
      include  $path . 'people/404.inc.php'; 
      exit();
    }
    else 
    {
      // check whether the member belongs to Mathematics group
      try 
      {
        $dept = 'Mathematics'; 
        $s = get_member_dept($dept, $email); 
      }
      catch (PDOException $e) 
      {
        $error = 'Error fetching the right department: ' . $e->getMessage();
        include $path . '_includes/error.html.php';
        exit();
      }

      if ($s->rowCount() != 1) 
      {
        //display custom error saying the page belongs to this site but the URL is incorrect
        $dept = 'Mathematics';
        include  $path . 'people/404.custom.inc.php';
        exit();
      }
      else 
      {
        //check the status current/past/alumnus
        try 
        {
          $dept = 'Mathematics';
          $s = get_current_academic_member($email, $dept);

          // echo $email . '<br/>' . $dept . '<br />' . $s->rowCount(); exit();
       }
        catch (PDOException $e) 
        {
          $error = 'Error checking whether the current member' . $e->getMessage();
          include $path . '_includes/error.html.php';
          exit();
        }
        if ($s->rowCount() != 1) 
        {
          //tell that the profile requested belongs to an alumnus
          include  $path . 'people/404.alumni_warning.inc.php';
          exit();
        }
        else 
        {
          //proceed
          $row = $s->fetch();

          $id             = trim($row['id']);
          $name           = trim($row['name']);
          $desig_parent   = trim($row['desig_parent']);
          $desig          = trim($row['desig']);
          $dept           = trim($row['dept']);
          $subgp          = trim($row['subgp']);
          $email          = trim($row['email']);
          $email2         = trim($row['email2']);
          $fax            = trim($row['fax']);
          $room_no        = trim($row['room_no']);
          $phone_off1     = trim($row['phone_off1']);
          $phone_off2     = trim($row['phone_off2']);
          $phone_res1     = trim($row['phone_res1']);
          $phone_res2     = trim($row['phone_res2']);
          $research_area  = trim($row['research_area']);
          $interest_area  = trim($row['interest_area']);
          $personal_site  = trim($row['personal_site']);

          include $path . 'people/profile/profile_responsive.html.php';
        }
      }
    }
  }

