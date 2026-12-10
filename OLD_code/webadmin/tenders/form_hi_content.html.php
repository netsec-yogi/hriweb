<!-- file path -->
<?php 
  $pagetitle = 'Add/Edit Tenders and upload tender documents';
  include $path . 'includes/head-admin-responsive.html.php';
?>

<div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1> 
        <form class="editform" action="?<?php htmlout($action); ?>" method="post" enctype="multipart/form-data">
          <?php //foreach ($tenders as $tender): ?>
          <fieldset>
            <!-- ref. no -->
            <div class="label">
              <label for="ref_no">Tender Reference Number: </label>
              <input type="text" name="ref_no" id="ref_no" value="<?php htmlout($ref_no); ?>"  
                title="Only alphates, numbers, hyphen(-), underscore(_) and foward slash(/) are allowed." readonly />
            </div>

            <!--deescription-->
            <div class="label">
              <label for="tender_content">Description in English: </label>
              <textarea id="tender_content" class="no-format-text" name="tender_content" rows="3" cols="40" readonly><?php
                      markdownout($tender_content); ?></textarea>
            </div><!--end description-->

            <!--deescriptionHindi-->
            <div class="label">
              <label for="tender_content_hi">Description in Hindi: </label>
              <textarea id="tender_content_hi" class="format-text" name="tender_content_hi" rows="3" cols="40" required><?php
                      markdownout($tender_content_hi); ?></textarea>
            </div><!--end descriptionHindi-->

            <div>
            <input type="hidden" name="tender_id" value="<?php htmlout($tender_id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"></div>
          </div><!--end div -->
        <?php //endforeach; ?>
          </fieldset>
        </form>
	<p><a href="/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <?php include $path . '_includes/includes/footer-cms2.html.php'; ?>
  </body>
</html>
