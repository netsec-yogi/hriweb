<?php 
  $pagetitle = 'Add/Edit Talk Category Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content">
      
        <div class="main">
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--talk_category Name-->
              <div>
                <label for="talk_category_name">Talk Category Name*: </label>
                <input type="text" name="talk_category_name" id="talk_category_name" value="<?php htmlpurifyout($talk_category_name); ?>">
              </div><!--end talk_category Name-->
              <div>
                <label for="talk_category_name_hi">Talk Category Name in Hindi*: </label>
                <input type="text" name="talk_category_name_hi" id="talk_category_name_hi" value="<?php htmlpurifyout($talk_category_name_hi); ?>">
              </div><!--end talk_category Name-->
            </fieldset>
            
            <div>
              <div class="left"><input type="hidden" name="talk_category_id" value="<?php
                  htmlout($talk_category_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"></div>
            </div><!--end div -->
          </form>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms.html.php'; ?>
  
  </body>
</html>
