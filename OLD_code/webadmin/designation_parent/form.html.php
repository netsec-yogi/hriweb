<?php 
  $pagetitle = 'Add/Edit Designation Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content">
      
        <div class="main">
	 <p><a href="../">Return to CMS home</a></p>
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--designation Name-->
              <div>
                <label for="parent_name">Parent Designation Name*: </label>
                <input type="text" name="parent_name" id="parent_name" value="<?php htmlout($parent_name); ?>">
              </div><!--end designation Name-->
            </fieldset>
            
            <div>
              <div class="left"><input type="hidden" name="parent_id" value="<?php
                  htmlout($parent_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"></div>
            </div><!--end div -->
          </form>
           <p><a href="../">Return to CMS home</a></p>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>
