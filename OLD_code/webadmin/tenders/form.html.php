<?php 
  $pagetitle = 'Add/Edit Tenders and upload tender documents';
  include $path . 'includes/head-admin-responsive.html.php';
?>

<div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
        <h1 class="people"><?php htmlout($pageTitle); ?></h1> 
        <form class="editform" action="?<?php htmlout($action); ?>" method="post" enctype="multipart/form-data">
          <?php //foreach ($tenders as $tender): ?>
          <fieldset>
            <!-- ref. no -->
            <div class="label">
              <label for="ref_no">Tender Reference Number: </label>
              <input type="text" name="ref_no" id="ref_no" value="<?php htmlout($ref_no); ?>"  
                title="Only alphabets, numbers, hyphen(-), underscore(_) and foward slash(/) are allowed." required />
            </div>

            <!--deescription-->
            <div class="label">
              <label for="tender_content" class="label-block">Description*: </label>
            </div>
            <div>
              <textarea id="ckeditor" class="ckeditor" name="tender_content" rows="3" cols="40">
                <?php htmlpurifyout($tender_content); ?></textarea>
               <!--  <input type="text" name="tender_content"
                  id="tender_content" value="<?php //htmlout($tender_content); ?>" required /> -->
            </div><!--end description-->

            <!-- tender category -->
            <div class="label">
              <label for="tender_category">Tender Category</label>
              <select name="tender_category" id="tender_category">
		<option value="">Select ...</option>
                <?php foreach ($setlist as $key => $value): ?>
                <option value="<?php htmlout($value); ?>"
                  <?php
                  if ($tender_category == $value) 
                  {
                    echo 'selected';
                   } 
                  ?>><?php htmlout($value); ?></option>
              <?php endforeach; ?>
              </select>
            </div><!-- end tender category -->

            <!-- last date and time for submission -->
            <div class="label">
              <label for="tender_sub_date">Last date and time for submission of tender: </label>
              <!-- <input type="datetime-local" name="tender_sub_date" id="tender_sub_date" 
                value="<?php htmlout($tender_sub_date) ?>" required /> -->
                <input type="date" name="tender_sub_date" id="tender_sub_date" 
                value="<?php htmlout($tender_sub_date) ?>" required />
            </div>

            <!-- submission time -->
            <div class="label">
              <label for="tender_sub_time">Time of submission: </label>
                <input type="time" name="tender_sub_time" id="tender_sub_time" 
                value="<?php htmlout($tender_sub_time) ?>" required />
            </div>

            <!-- date and time of tender opening -->
            <div class="label">
              <label for="tender_open_date">Last date for tender opening: </label>
              <!-- <input type="datetime-local" name="tender_open_date" id="tender_open_date" 
                value="<?php htmlout($tender_open_date) ?>" required /> -->
                <input type="date" name="tender_open_date" id="tender_open_date" 
                value="<?php htmlout($tender_open_date) ?>" required />
            </div>

            <!-- opening time -->
            <div class="label">
              <label for="tender_open_time">Time of opening: </label>
                <input type="time" name="tender_open_time" id="tender_opentime" 
                value="<?php htmlout($tender_open_time) ?>" required />
            </div>

            <!-- last date and time for extended submission (if extended) -->
            <div class="label">
              <label for="tender_ext_sub_date">Last date and time for extended submission of tender (after extension): </label>
              <!-- <input type="datetime-local" name="tender_ext_sub_date" id="tender_ext_sub_date" 
                value="<?php htmlout($tender_ext_sub_date) ?>" /> -->
              <input type="date" name="tender_ext_sub_date" id="tender_ext_sub_date" 
                value="<?php htmlout($tender_ext_sub_date) ?>" />
            </div>

            <!-- extended submission time -->
            <div class="label">
              <label for="tender_ext_sub_time">Time (on extended submission date): </label>
                <input type="time" name="tender_ext_sub_time" id="tender_ext_sub_time" 
                value="<?php htmlout($tender_ext_sub_time) ?>" />
            </div>

            <!-- extended date and time of extended tender opening -->
            <div class="label">
              <label for="tender_ext_date">Last date and time for extended tender opening: </label>
              <input type="date" name="tender_ext_date" id="tender_ext_date" 
                value="<?php htmlout($tender_ext_date) ?>" />
            </div>

            <!-- extended time -->
            <div class="label">
              <label for="tender_ext_time">Time (on extended opening date): </label>
                <input type="time" name="tender_ext_time" id="tender_ext_time" 
                value="<?php htmlout($tender_ext_time) ?>" />
            </div>
              
            <!-- file path -->
            <div class="label">
              <label for="file_path">File Path (will be updated automatically when you upload the tender document): </label>
              <input type="text" name="file_path" id="file_path" value="<?php htmlout($file_path); ?>" readonly />
              <!-- <input type="submit" class="inline-button" value="upload" /> -->
            </div>

            <!-- current/archive -->
            <div class="label">
              <label for="current_archive">Is this tender online now? </label>
              <input type="checkbox" name="current_archive" id="current_archive" 
                value="current" 
                <?php if($current_archive == 'current'): ?> checked="checked" 
                <?php endif; ?> />Yes 
              
            </div>

            <div>
            <input type="hidden" name="tender_id" value="<?php htmlout($tender_id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"></div>
          </div><!--end div -->
        <?php //endforeach; ?>
          </fieldset>
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  <script src="../js/ckeditor.js"></script>
  </body>
</html>
