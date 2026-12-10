<?php 
  $pagetitle = 'Add/Edit Speaker\'s Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id ="content" class="row row-padding content group">
      
        <div class="main">
          <h1 class="people"><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--Fitst Name-->
              <div class="label">
                <label for="first_name">First Name*: </label>
                <input type="text" name="first_name" id="first_name" value="<?php htmlout($first_name); ?>" />
              </div><!--end First Name-->
              <div class="label">
                <label for="first_name_hi">First Name in Hindi*: </label>
                <input type="text" name="first_name_hi" id="first_name_hi" value="<?php htmlout($first_name_hi); ?>" />
              </div><!--end First Name in Hindi-->

              <!--Middle Name-->
              <div class="label">
                <label for="middle_name">Middle Name*: </label>
                <input type="text" name="middle_name" id="middle_name" value="<?php htmlout($middle_name); ?>" />
              </div><!--end First Name-->
              <div class="label">
                <label for="middle_name_hi">Middle Name in Hindi*: </label>
                <input type="text" name="middle_name_hi" id="middle_name_hi" value="<?php htmlout($middle_name_hi); ?>" />
              </div><!--end First Name in Hindi-->

              <!--Last Name-->
              <div class="label">
                <label for="last_name">Last Name*: </label>
                <input type="text" name="last_name" id="last_name" value="<?php htmlout($last_name); ?>" required />
              </div><!--end First Name-->
              <div class="label">
                <label for="last_name_hi">Last Name in Hindi*: </label>
                <input type="text" name="last_name_hi" id="last_name_hi" value="<?php htmlout($last_name_hi); ?>" required />
              </div><!--end First Name-->

            </fieldset>
            
            <div>
              <input type="hidden" name="speaker_id" value="<?php
                  htmlout($speaker_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
            </div><!--end div -->
          </form>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>
