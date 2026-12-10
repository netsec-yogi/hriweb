<?php 
  $pagetitle = 'Add/Edit Telephone Number(s):';
  include $path . 'includes/head-admin-responsive.html.php';
?>

<div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
       
        <h1 class="people"><?php htmlout($pageTitle); ?></h1> 

        <form class="editform" action="?<?php htmlout($action); ?>" method="post">
          <fieldsset>
            <!--common service-->
            <div class="label">
              <label for="common_service">Service Name*: </label>
              <input type="text" name="common_service" id="common_service" value="<?php htmlout($common_service); ?>" title="This field is mandatory; don't try to leave simple white spaces here!" required />
            </div><!--end common service-->

            <!-- telephone number-->
            <div class="label">
              <label for="telephone">Telephone Number*: </label>
              <input type="text" name="telephone" id="telephone" value="<?php htmlout($telephone); ?>" title="Please enter the phone number. This field is mandatory; don't try to leave simple white spaces here!" required />
            </div><!--end telephone number-->
          </fieldset>
          
          <fieldset>
            <div class="label">
              <input type="hidden" name="id" value="<?php htmlout($id); ?>" />
              <input type="submit" name="<?php htmlout($action); ?>" class="submit-button" value="<?php htmlout($button); ?>" />              
            </div>
          </fieldset>
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>