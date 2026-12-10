<?php 
  $pagetitle = 'Add/Edit current Affiliation/Designation';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
    
      <div class="main">
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>
        <div class="blue-box">
          If the desired affiliation is not listed in the drop down, please <a href="/webadmin/affiliation/">click here</a> to add the new affiliation and come back.
        </div><!-- /.blue-box -->
          <h2>Name: <?php htmlout($name); ?></h2>
          <h3>Status: <?php htmlout(trim($_POST['mem_status'])); ?></h3>

        <form class="editform" action="?<?php htmlout($action); ?>" method="post">
          
          <!-- Current Designation-->
            <div class="label">
              <label for="cur_desig">Current Designation: </label>
              <select name="cur_desig[]" id="designation" class="form-elements">
                <option value="">Select...</option>
                <?php foreach ($desigs as $designation): ?>
                
                <option value="<?php htmlout($designation['designation_id']); ?>"
                  <?php 
                    if ($designation['selected']) 
                    {
                      echo "selected";
                    } 
                ?>><?php htmlout($designation['designation_name']); ?></option>

                <?php endforeach; ?>
              </select>
            </div><!--end Current Designation-->

          <div class="space15"></div>
          
            <!--Current Affiliation-->
            <div class="label">
              <label for="affiliation">Current Affiliation*: </label>
              <select name="affiliation[]" id="affiliation" class="form-elements" data-placeholder="Select ...">
                
                <option value="">Select...</option>
                <?php foreach ($affiliations as $affiliation): ?>
                
                <option value="<?php htmlout($affiliation['aff_id']); ?>"
                  <?php  
                    if ($affiliation['selected']) 
                    {
                      echo 'selected';
                    }
                  ?>><?php htmlout($affiliation['affiliation_name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div><!--end Discipline-->
          <!-- </fieldset> -->

          <div class="space15"></div>

         
          <div class="label">
            <!-- <div class="left"> --><input type="hidden" name="id" value="<?php
                htmlout($id); ?>">
                <input type="hidden" name="mem_status" value="<?php htmlout($mem_status_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"><!-- </div> -->
          </div><!--end div -->
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

      <?php include $path . 'includes/footer-cms.html.php'; ?>
  </body>
</html>
