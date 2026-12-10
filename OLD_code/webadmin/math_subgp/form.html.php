<?php 
  $path = '/var/www/htdocs/';
  include_once '/usr/src/_includes/magicquotes.inc.php';
  include_once '/usr/src/_includes/helpers.inc.php'; 
  include '/usr/src/_includes/db.inc.php'; 

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title><?php htmlout($pageTitle); ?></title>
    <title>Harish-Chandra Research Institute, Prayagraj (Allahabad)</title>
    <link href="../../css/test2-style.css" rel="stylesheet" type="text/css" media="screen" ?>
    <link href="../../css/style-members.css" rel="stylesheet" type="text/css" media="screen" />
    <link href="../../css/dropDown_css3.css" rel="stylesheet" type="text/css" />
    <link href="../../css/foot-nav.css" rel="stylesheet" type="text/css" />
  </head>
  <body>
    <div class="container">
      <div class="wrap">
        
      <div class="topnav"><a href="../../hindi_site">Hindi Version</a></div><!-- end .topnav --> 
        <header>
          <img src="../../../images/headers/header-name.png" alt="HRI-logo Harish-Chandra Research Institute" />
        </header>
       </div><!--End .wrap-->
       <?php include '../../includes/nav.html.php'; ?> 
     <div class="content">
    
      <div class="main">
        <h1><?php htmlout($pageTitle); ?></h1>
        <form action="?<?php htmlout($action); ?>" method="post">
          <fieldset>
            <!--math subgroup Name-->
            <div>
              <label for="subgp_name">Math Subgroup Name*: <input type="text" name="subgp_name"
                  id="subgp_name" value="<?php htmlout($subgp_name); ?>"></label>
            </div><!--end math subgroup Name-->

            <!--short Name-->
            <div>
              <label for="short_name">Short name for the subgroup, if any: <input type="text" name="short_name"
                  id="short_name" value="<?php htmlout($short_name); ?>"></label>
              <p>e.g. 'NT' for Number Theory</p>
            </div><!--end short Name-->
          </fieldset>
          
          <div>
            <div class="left"><input type="hidden" name="id" value="<?php
                htmlout($id); ?>">
            <input type="submit" value="<?php htmlout($button); ?>"></div>
          </div><!--end div -->
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <div class="foot">
    <footer>
      <div class="update"> 
      <?php include '../../includes/inc/update.inc.php'; ?>
        </div>

      <?php include '../../includes/footer.html.php'; ?>
  </body>
</html>
