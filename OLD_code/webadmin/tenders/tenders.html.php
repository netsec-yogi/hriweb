
<?php 
 $pagetitle = 'List Tenders'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
      
        <div class="main">
          <h1>Manage Tenders</h1>
	  <p><a href="/webadmin/">Return to CMS home</a></p>
          <p><a href="?add">Add new Tender Notice</a></p>
          <ul>
            <?php foreach ($tenders as $tender): ?>
            <li>
              <div class="label">
                <form action="" method="post">
                  <!-- ref. no -->
                  <h3 class="news">Refernece Number: <?php echo ' '. html($tender['ref_no']); ?></h3>
                  <!-- category -->
                  <p><strong>Category: </strong><?php htmlout($tender['tender_category']); ?></p>
                  <!-- brief description -->
                  <p>
                    <strong>Description: </strong><?php htmlpurifyout($tender['description']); ?>
                  </p>
                  <!-- submission date time -->
                  <p>
                    <strong>Tender Submission Date:</strong> <?php echo ' ' . html($tender['sub_date']); ?>
                    <?php htmlout($tender['sub_time']); ?>
                  </p>
                  <!-- opening date time -->
                  <p>
                    <strong>Date of tender opening:</strong> <?php echo ' ' . html($tender['open_date']); ?>
                    <?php htmlout($tender['open_time']); ?>
                  </p>
                  <!-- extension date -->
                  <p>
                    <strong>Tender Extension Date (if any):</strong> <?php echo ' ' . html($tender['ext_date']); ?>
                    <?php htmlout($tender['ext_time']); ?>
                  </p>
                
                  <div class="inline-submit">
                    <input type="hidden" name="tender_id" value="<?php echo $tender['tender_id']; ?>" />
                    <input type="submit" class="inline-button" name="action" value="Edit" />
                  </div>
                </form>

                <form action="" method="post">
                  <div class="inline-submit">
                    <input type="hidden" name="tender_id" value="<?php echo $tender['tender_id']; ?>" />
                    <input type="submit" class="inline-button" name="action" value="Delete" />
                  </div>
                </form>
              </div>
              <!-- file upload -->
              <!-- <p><strong>Upload Document smaller than 1 MB:</strong></p>  -->
              <div>
                <form action="" method="post" enctype="multipart/form-data">  
                  <!-- file uploading -->
                  <div class="label">
                    <label for="upload">Upload Document smaller than 1 MB: </label>
                    <input type="file" id="upload" name="tender_doc" id="upload" />
                  </div>
                 
                  <div class="inine-submit">
                    <input type="hidden" name="tender_id" value="<?php echo $tender['tender_id']; ?>" />
                    <input type="hidden" name="action" value="upload">
                    <input type="submit" class="inline-button" value="Upload">
                  </div>
                
                </form>
              </div><hr />

            </li>
            <?php endforeach; ?>
          </ul>

          <p><a href="../">Return to CMS home</a></p>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
  </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms.html.php'; ?>
  </body>
</html>
