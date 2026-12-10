<?php 
  $pagetitle = 'Add/Edit affiliation Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id ="content" class="row row-padding content group">
      
        <div class="main">
          <h1 class="people"><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--affiliation Name-->
              <div class="label">
                <label for="aff_name">affiliation Name*: </label>
                <input type="text" name="aff_name" id="aff_name" value="<?php htmlout($aff_name); ?>">
              </div><!--end affiliation Name-->
              <div class="label">
                <label for="aff_name">affiliation Name in Hindi*: </label>
                <input type="text" name="aff_name_hi" id="aff_name_hi" value="<?php htmlout($aff_name_hi); ?>">
              </div><!--end affiliation Name in Hindi-->

              <!-- place -->
              <div class="label">
                <label for="place">Place: </label>
                <input type="text" name="place" id="place" value="<?php htmlout($place); ?>">
              </div>
              <div class="label">
                <label for="place">Place in Hindi: </label>
                <input type="text" name="place_hi" id="place_hi" value="<?php htmlout($place_hi); ?>">
              </div>
              <!-- end place -->

              <!-- country -->
              <div class="label">
                <label for="country">Country: </label>
                <input type="text" name="country" id="country" value="<?php htmlout($country); ?>">
              </div>
              <div class="label">
                <label for="country">Country in Hindi: </label>
                <input type="text" name="country_hi" id="country_hi" value="<?php htmlout($country_hi); ?>">
              </div>
              <!-- end country -->

              <!-- affiliation acronym -->
              <div class="label">
                <label for="aff_acronym">Acronym (short name) of the affiliation (if any): </label>
                <input type="text" name="aff_acronym" id="aff_acronym" value="<?php htmlout($aff_acronym); ?>">
              </div>
              <div class="label">
                <label for="aff_acronym">Acronym (short name) of the affiliation in Hindi (if any): </label>
                <input type="text" name="aff_acronym_hi" id="aff_acronym_hi" value="<?php htmlout($aff_acronym_hi); ?>">
              </div>
              <!-- end affiliation acronym -->

            </fieldset>
            
            <div>
              <input type="hidden" name="aff_id" value="<?php
                  htmlout($aff_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
            </div><!--end div -->
          </form>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>
