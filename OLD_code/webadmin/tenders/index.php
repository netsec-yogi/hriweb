<?php
  $path = $_SERVER['DOCUMENT_ROOT'] . '/';
  
  include_once '/usr/src/_includes/magicquotes.inc.php';
  require_once '/usr/src/_includes/access.inc.php'; 
  include_once '/usr/src/_includes/helpers.inc.php';
  include_once '/usr/src/_includes/_functions.inc.php';
  require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';


  //log in first!
  if (!userIsLoggedIn()) 
  {
    include 'webadmin/login.html.php'; 
    exit();
  }

  //Only Account Adminstrator
  if ((!userHasRole('Tender Admin')))
  {
    $error = 'Only Tender Notice Administrators may access this page.';
    include $path . 'webadmin/accessdenied.html.php';
    exit();
  }


  /** to add a new tender notice */

  if (isset($_GET['add']))
  {
    include '/usr/src/_includes/db.inc.php';

    //check the role
    include 'roles.inc.php';

    $pageTitle = 'New Tender Notice';
    $action = 'addform';
    $ref_no ='';
    $tender_content = '';
    $tender_sub_date = '';
    $tender_open_date = '';
    $tender_ext_sub_date = '';
    $tender_ext_date = '';
    $tender_category = '';
    $tender_id = '';
    $file_path = '';
    $file_name = '';
    $current_archive = '';
    $button = 'Add';

    $uploaded_by = $role;

    if ($role == 'Tender Admin' || $role == 'Tender Admin Engg' || $role == 'Tender Admin SPO') 
    {
      $visibility = 'yes';
    }
    else { $visibility = 'no'; }
    

    // Build the list of tenders
    try
    {
      $s = get_all_tenders();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching list of tenders.';
      include $path . '_includes/error.html.php';
      exit();
    }

    foreach ($result as $row)
    {
      $tenders[] = array(
        'tender_id' => $row['tender_id'],
	'tender_category' => $row['tender_category'],
        'ref_no' => $row['ref_no'],
        'tender_content' => $row['tender_content'], 
        'tender_content_hi' => $row['tender_content_hi'], 
        'file_path' => $row['file_path'], 
        'file_data' => $row['file_data'],
        'tender_sub_date' => $row['tender_sub_date'],
        'tender_open_date' => $row['tender_open_date'], 
        'tender_ext_sub_date' => $row['tender_ext_sub_date'],
        'tender_ext_date' => $row['tender_ext_date'], 
        'current_archive' => $row['current_archive'],
        'uploaded_by' => $row['uploaded_by'], 
        'last_updated' => $row['last_updated'], 
        'visibility' => $row['visibility']);
    } 

    include 'get_category.inc.php';
    include 'form.html.php';
    exit();
  } 

  // to upload tender document
  if (isset($_POST['action']) and $_POST['action'] == 'upload')
  {
    $tender_id = html(trim($_POST['tender_id']));

     //define("UPLOAD_DIR", "/var/www/htdocs/uploads/");
	define("UPLOAD_DIR", "/homedirs/tenders/public_html/uploads/");

    if (!empty($_FILES["tender_doc"])) 
    {
      $tender_doc = $_FILES["tender_doc"];
 
      if ($tender_doc["error"] !== UPLOAD_ERR_OK) 
      {
        $error = "An error occurred.";
        include $path . '_includes/error.html.php';
        exit();
      }

      // ensure a safe filename
      $name = preg_replace("/[^A-Z0-9._-]/i", "_", $tender_doc["name"]); 

      // don't overwrite an existing file
      $i = 0;
      $parts = pathinfo($name);
      while (file_exists(UPLOAD_DIR . $name)) 
      {
          $i++;
          $name = $parts["filename"] . "-" . $i . "." . $parts["extension"];
      }

     // preserve file from temporary directory
      $success = move_uploaded_file($tender_doc["tmp_name"], UPLOAD_DIR . $name);
      if (!$success) 
      { 
          $error = 'Unable to save file.';
          include $path . '_includes/error.html.php';
          exit();
      }

      // set proper permissions on the new file
      chmod(UPLOAD_DIR . $name, 0644);

      //update the file path with the filename
      include '/usr/src/_includes/db.inc.php';

      $file_path =  'http://www.hri.res.in/~tenders/uploads/'. $name;

      include 'update_file_path.inc.php';

      header('Location: .');
      exit();
    }
  }

  //adding the new designation name

  if (isset($_GET['addform']))
  {
    include '/usr/src/_includes/db.inc.php'; 

    include 'form_validation.inc.php';
    //Add the new tender
    include 'add_tender.inc.php';

    header('Location: .');
    exit();
  }
  //to edit/update the existing tender

  if (isset($_POST['action']) and $_POST['action'] == 'Edit')
  {
    include '/usr/src/_includes/db.inc.php';

    $pageTitle = 'Edit Tender';
    $action = 'editform';
    $button = 'Update';    

    include 'edit.inc.php';
    
    include 'get_category.inc.php';    
    include 'form.html.php';
    exit();
  }

  if (isset($_GET['editform']))
  {
    include '/usr/src/_includes/db.inc.php';

    //form validation
    include 'form_validation.inc.php';

    //update
    include 'update_tender.inc.php';

    header('Location: .');
    exit();
  }

  //Delete the selected tender
  if (isset($_POST['action']) and $_POST['action'] == 'Delete')
  {
    include '/usr/src/_includes/db_admin.inc.php';

    //get the id
    $tender_id = html(trim($_POST['tender_id']));

    //delete the tender
    include 'delete_tender.inc.php';

    header('Location: .');
    exit();
  }


  // Display the list of tenders in the db
  include '/usr/src/_includes/db.inc.php';

  try
  {
    $result = $pdo->query("SELECT `tender_id` AS tender_id,tender_category,  `ref_no` AS ref_no, `tender_content` AS description, 
              `file_path` AS file_path, `file_data` AS file_name, 
              DATE_FORMAT(`tender_sub_date`, '%d-%m-%Y') AS sub_date,      
              DATE_FORMAT(`tender_sub_time`,'%H:%i:%s') AS sub_time, 
              DATE_FORMAT(`tender_open_date`,'%d-%m-%Y') AS open_date, 
              DATE_FORMAT(`tender_open_time`,'%H:%i:%s') AS open_time, 
              DATE_FORMAT(`tender_ext_sub_date`, '%d-%m-%Y') AS ext_sub_date,      
              DATE_FORMAT(`tender_ext_sub_time`,'%H:%i:%s') AS ext_sub_time, 
              DATE_FORMAT(`tender_ext_date`,'%d-%m-%Y') AS ext_date, 
              DATE_FORMAT(`tender_ext_time`,'%H:%i:%s') AS ext_time,
              current_archive
            FROM tenders 
            ORDER BY tender_open_date DESC"); 
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of tender notices from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($result as $row)
  {
    $tenders[] = array(
        'tender_id' => $row['tender_id'],
	'tender_category' => $row['tender_category'],
        'ref_no' => $row['ref_no'],
        'description' => $row['description'], 
        'file_path' => $row['file_path'], 
        'file_name' => $row['file_name'],
        'sub_date' => $row['sub_date'],
        'sub_time' => $row['sub_time'],
        'open_date' => $row['open_date'], 
        'open_time' => $row['open_time'],
        'ext_date' => $row['ext_date'], 
        'ext_time' => $row['ext_time'], 
        'current_archive' => $row['current_archive']);
  }

  include 'tenders.html.php'; 

?>
