<?php  
  
  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';

  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';

  //log in first!
  if (!userIsLoggedIn()) 
  {
    include $path . 'webadmin/login.html.php'; 
    exit();
  }

  if (!userHasRole('Publication Editor'))
  {
    $error = 'Only Account Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }

  /*---------------------------------------------------------------------*/
  /* build the  list of academicians */
  include  '/usr/src/_includes/db.inc.php';

  try
  {
    $sql = "SELECT people.id, people.last_name AS lname, 
      CONCAT_WS(' ', first_name, middle_name, last_name) AS name, 
      mem_temp.desig_parent, mem_temp.desig, mem_temp.dept
      FROM people 
      LEFT OUTER JOIN 
        (SELECT mem_desig_discipline.people_id AS id, designation.designation_parent AS desig_parent,
          GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
          GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept
        FROM mem_desig_discipline 
        LEFT JOIN people ON people.id = mem_desig_discipline.people_id
        INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
        INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
        GROUP BY designation.designation_parent, discipline.discipline_name, people.id, people.last_name) AS mem_temp 
      ON mem_temp.id = people.id 
      WHERE (dept = 'Mathematics' OR dept = 'Physics') AND (desig NOT LIKE 'Web%' AND desig NOT LIKE 'Project Admin%')
      ORDER BY mem_temp.dept ASC, people.last_name ASC";
  $s = $pdo->prepare($sql);
  $s->execute(); 
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching the list of academic members ';
    include $path . '_includes/error.html.php';
    exit();
  }
  $members = '';
  $action = 'list_publications/';
  $success = '';
  foreach ($s as $row) 
  {
    $members[] = array('id' => $row['id'] , 'name' => $row['name']);
  }

  include 'people.html.php';
  exit();

