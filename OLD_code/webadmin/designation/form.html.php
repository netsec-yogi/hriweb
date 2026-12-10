<?php 
  $pagetitle = 'Add/Edit Designation Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id ="content" class="row row-padding content group">
      
        <div class="main">
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--designation Name-->
              <div class="label">
                <label for="designation_name">Designation Name*: </label>
                <input type="text" name="designation_name" id="designation_name" value="<?php htmlout($designation_name); ?>">
              </div><!--end designation Name-->

              <!-- designatin parent -->
              <div class="label">
                <label for="parent">Category of the Designation:</label>
                <select name="parent" id="parent">
                  
                  <?php foreach ($designations_parent as $parent) { ?>
                  
                  <option value="<?php echo $parent['parent_name']; ?>"
                    <?php 
                      if($parent['parent_name'] == $designation_parent) 
                      {
                        echo 'selected';
                      }
                    ?>><?php echo $parent['parent_name']; } ?></option>
                  <?php //endforeach; ?>
                
                </select>
              </div>
            </fieldset>
            
            <div>
              <input type="hidden" name="designation_id" value="<?php
                  htmlout($designation_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
            </div><!--end div -->
          </form>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>