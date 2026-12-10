<?php 
  $pagetitle = 'Add/Edit Top5';
?>
   <?php include $path . 'includes/head-admin-responsive.html.php'; ?>
    <div class="container">
     <div class="content">
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>

        <p><?php //echo $msg; ?></p>
        <div class="row row-padding group">
          <p>Publication Title: <em><?php htmlout($pub_title); ?></em></p>

          <form class="editform" action="<?php //htmlout($action); ?>" method="post">
            <fieldset>
              <!-- Top5 -->
              <div class="label">
                <label for="top5">Rate your publication in the list of your 'top 5'; else leave '0'</label>
                <select name="Top5" id="Top5">
                  <option value=0
                    <?php if ($Top5 == 0) { echo 'selected';} ?>
                  >0</option>
                  <option value=1
                    <?php if ($Top5 == 1) { echo 'selected';} ?>
                  >1</option>
                  <option value=2
                    <?php if ($Top5 == 2) { echo 'selected';} ?>
                  >2</option>
                  <option value=3
                    <?php if ($Top5 == 3) { echo 'selected';} ?>
                  >3</option>
                  <option value=4
                    <?php if ($Top5 == 4) { echo 'selected';} ?>
                  >4</option>
                  <option value=5
                    <?php if ($Top5 == 5) { echo 'selected';} ?>
                  >5</option>
                </select>
              </div>
              <div class="label">
                <!-- <div class="left"> -->
                <input type="hidden" name="publication_id" value="<?php htmlout($publication_id); ?>">
                <input type="hidden" name="id" value="<?php 
                      if ($id != '') { htmlout($id); } 
                      else 
                      {
                        $id = $_POST['id'];
                        htmlout($id);
                      }
                    ?>" />
                <input type="submit" name="action" value="<?php htmlout($button); ?>" class="submit-button" /></div>

              </div><!--end div -->
              </fieldset>
            </form>
          </div> <!-- end .row.row-padding.group -->
	 <p><a href="/webadmin/">Return to CMS home</a></p>
        </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
      <?php include $path . 'includes/footer-cms2.html.php'; ?>

  </body>
</html>
