<?php 
  $pagetitle = 'Add/Edit Discipline Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content">
      
        <div class="main">
	  <p><a href="../">Return to CMS home</a></p>
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--discipline Name-->
              <div>
                <label for="discipline_name">Discipline Name*: </label>
                <input type="text" name="discipline_name" id="discipline_name" value="<?php htmlout($discipline_name); ?>">
              </div><!--end discipline Name-->
            </fieldset>
            
            <div>
              <div class="left"><input type="hidden" name="discipline_id" value="<?php
                  htmlout($discipline_id); ?>">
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
