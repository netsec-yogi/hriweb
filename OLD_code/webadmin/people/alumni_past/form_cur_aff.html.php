<?php 
  $pagetitle = 'Add/Edit current Affiliation/Designation';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
    
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>
        <h2>Name: <?php echo html($first_name) . ' ' . html($middle_name) . ' ' . html($last_name); ?></h2>
        <h3><?php htmlout($current_status); ?></h3>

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
            <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            <input type="hidden" name="mem_status" value="<?php htmlout($mem_status); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
          </div><!--end div -->
        </form>
	<p><a href="/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

      <?php include $path . 'includes/footer-cms.html.php'; ?>
  </body>
</html>
