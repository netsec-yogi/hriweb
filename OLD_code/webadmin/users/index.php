<?php 

$path = '/var/www/htdocs/';

include_once '/usr/src/_includes/magicquotes.inc.php'; 

include_once '/usr/src/_includes/helpers.inc.php';

require_once '/usr/src/lib/password_compatibility_library.php';

require_once '/usr/src/_includes/access.inc.php';


if (!userIsLoggedIn())
{
  include $path . 'webadmin/login.html.php';
  exit();
} 

if (isset($_POST['action']) and $_POST['action'] == "Proceed") 
{
  include $path . '_includes/db.inc.php';

  try
  {
    $sql = 'SELECT people_id, email, password FROM users WHERE email = :email';
    $s = $pdo->prepare($sql);
    $s->bindValue(':email', $_POST['email']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching ' . $_POST['email'];
    include 'error.html.php';
    exit();
  } 

  $row = $s->fetch();

  $pageTitle = 'Login';
  $action = 'userIsLoggedIn';
  $email = $row['email'];
  $hash = $row['password'];
  $people_id = $row['people_id'];
  $button = 'Log in';
  
  include $path . 'webadmin/login.html.php';
  exit();
 /* header('Location: .');
  exit();*/
}

//Only Account Adminstrator
if (!userHasRole('Account Administrator'))
{
  $error = 'Only Account Administrators may access this page.';
  include '../accessdenied.html.php';
  exit();
}

//To add new user
//First check the previlege
if (isset($_GET['add']))
{
  include '/usr/src/_includes/db.inc.php';

  $pageTitle = 'New User';
  $action = 'addform';
  $email = '';
  $id = '';
  $button = 'Add user';

  // Build the list of roles
  try
  {
    $result = $pdo->query('SELECT role_id, description FROM role');
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of roles.';
    include 'error.html.php';
    exit();
  }

  foreach ($result as $row)
  {
    $roles[] = array(
      'role_id' => $row['role_id'],
      'description' => $row['description'],
      'selected' => FALSE);
  }


  include 'form.html.php';
  exit();
}

//Adding new user
if (isset($_GET['addform']))
{
  include '/usr/src/_includes/db.inc.php';

  $email = html(trim($_POST['email']));
  try 
  {
    $sql = "SELECT people.id 
            FROM people
            WHERE email = :email";
    $s = $pdo->prepare($sql);
    $s->bindValue(':email', $email);
    $s->execute();
  }
  catch(PDOException $e) 
  {
    $error ='Error fetching the desired member.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();
  $people_id = $row['id'];

  try
  {
    $sql = 'INSERT INTO users SET
        people_id = :people_id,
        email = :email';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $people_id);
    $s->bindValue(':email', $email);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error adding submitted email of the member to users table.' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  $people_id = $pdo->lastInsertId();

  if (isset($_POST['roles']))
  {
    foreach ($_POST['roles'] as $role)
    {
      try
      {
        $sql = 'INSERT INTO userrole SET
            people_id = :people_id,
            role_id = :role_id';
        $s = $pdo->prepare($sql);
        $s->bindValue(':people_id', $people_id);
        $s->bindValue(':role_id', $role);
        $s->execute();
      }
      catch (PDOException $e)
      {
        $error = 'Error assigning selected role to the member.';
        include '/usr/src/includes/error.html.php';
        exit();
      }
    }
  }

  header('Location: .');
  exit();
}

if (isset($_POST['action']) and $_POST['action'] == 'Edit')
{
  include '/usr/src/_includes/db.inc.php';

  try
  {
    $sql = 'SELECT people_id, email, password FROM users WHERE people_id = :people_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['people_id']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching user details.';
    include 'error.html.php';
    exit();
  }

  $row = $s->fetch();

  $pageTitle = 'Edit User';
  $action = 'editform';
  $email = $row['email'];
  $password = $row['password'];
  $people_id = $row['people_id'];
  $button = 'Update user';

  // Get list of roles assigned
  try
  {
    $sql = 'SELECT role_id FROM userrole WHERE people_id = :people_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $people_id);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of assigned roles.';
    include 'error.html.php';
    exit();
  }

  $selectedRoles = array();
  foreach ($s as $row)
  {
    $selectedRoles[] = $row['role_id'];
  }

  // Build the list of all roles
  try
  {
    $result = $pdo->query('SELECT role_id, description FROM role');
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of roles.';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($result as $row)
  {
    $roles[] = array(
      'role_id' => $row['role_id'],
      'description' => $row['description'],
      'selected' => in_array($row['role_id'], $selectedRoles));
  }

  include 'form.html.php';
  exit();
}

if (isset($_GET['editform']))
{
  include '/usr/src/_includes/db_admin.inc.php'; 

  //insert the user into the users table, if not exist. Come back again 
  try
  {
    $sql = 'UPDATE users SET
        email = :email
        WHERE people_id = :people_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['people_id']);
    $s->bindValue(':email', $_POST['email']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error updating submitted user in users table.';
    include 'error.html.php';
    exit();
  }

  //update the role of the user
  //Delete if the user exists already in userrole
  try
  {
    $sql = 'DELETE FROM userrole WHERE people_id = :people_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['people_id']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error removing obsolete user role entries.';
    include 'error.html.php';
    exit();
  }

  //update with the details submitted
  if (isset($_POST['roles']))
  {
    foreach ($_POST['roles'] as $role)

    {
      try
      {
        $sql = 'INSERT INTO userrole SET
            people_id = :people_id,
            role_id = :role_id';
        $s = $pdo->prepare($sql);
        $s->bindValue(':people_id', $_POST['people_id']);
        $s->bindValue(':role_id', $role);
        $s->execute();
      }
      catch (PDOException $e)
      {
        $error = 'Error assigning selected role to the user.';
        include $path . '_includes/error.html.php';
        exit();
      }
    }
  }

  header('Location: .');
  exit();
}

if (isset($_POST['action']) and $_POST['action'] == 'Delete Password') 
{
  include '/usr/src/_includes/db_admin.inc.php';

  //Delete the saved password hash from the database
  
  $password = '';

  try 
  {
    $sql = "UPDATE users SET 
            password = :password 
            WHERE people_id = :people_id";
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['people_id']);
    $s->bindValue(':password', $password);
    $s->execute();
  }
  catch (PDOException $e) 
  {
    $error = 'Error deleting the saved password.';
    include $path . '_includes/error.html.php';
    exit();
  }
}

if (isset($_POST['action']) and $_POST['action'] == 'Delete User')
{
  include '/usr/src/_includes/db_admin.inc.php';

  // Delete role assignments for this user
  try
  {
    $sql = 'DELETE FROM userrole WHERE people_id = :people_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['people_id']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error removing user from roles.';
    include $path . '_includes/error.html.php';
    exit();
  }

  // Delete the user
  try
  {
    $sql = 'DELETE FROM users WHERE people_id = :people_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':people_id', $_POST['people_id']);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error deleting user.';
    include $path . '_includes/error.html.php';
    exit();
  }

  header('Location: .');
  exit();
}

// Display list of users
include '/usr/src/_includes/db.inc.php';

try
{
  $sql = 'SELECT people_id, email FROM users';
  $s = $pdo->prepare($sql);
  $s->execute();
}
catch (PDOException $e)
{
  $error = 'Error fetching users from the database!';
  include '/usr/src/_includes/error.html.php';
  exit();
}

foreach ($s as $row)
{
  $users[] = array('people_id' => $row['people_id'], 'email' => $row['email']);
}

include 'users.html.php';
