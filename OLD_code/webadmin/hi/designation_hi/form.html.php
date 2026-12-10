<?php 
  $pagetitle = 'Edit/Translate Designation Names in Hindi';
  include_once $path . 'includes/head-admin-responsive.html.php'; 
?>

    <div class="container">
       <div class="content">
      
        <div class="main">
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--Designation Name-->
              <div>
                <label for="designation_name">Designation Name: </label>
                <input type="text" name="designation_name" id="designation_name" value="<?php htmlout($designation_name); ?>" readonly>
              </div>
              <!--end designation Name-->
              <!--Designation Name in hindi-->
              <div>
                <label for="designation_name_hi">Designation Name in Hindi*: </label>
                <input type="text" name="designation_name_hi" id="designation_name_hi" value="<?php htmlout($designation_name_hi); ?>" required>
              </div>
              <!--end Designation Name in hindi-->
            </fieldset>
            
            <div class="inline-submit">
              <input type="hidden" name="designation_id" value="<?php htmlout($designation_id); ?>">
              <input type="submit" class="inline-edit" value="<?php htmlout($button); ?>">
            </div><!--end div -->
          </form>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
  </div><!--End of .container -->

      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
