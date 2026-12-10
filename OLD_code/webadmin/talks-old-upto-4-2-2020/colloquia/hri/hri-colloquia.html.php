<?php 
  $pagetitle = 'Log In'; 
  include $path . 'includes/head-admin-responsive.html.php';
  // include $path . '_includes/helpers.inc.php';
?>
  <pre><?php print_r($_POST); ?></pre>
  <div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
        <h1 class="people"><?php echo $pageTitle; ?></h1>
        <p><a href="?add">Add new </a></p>

        <div class="msg"><?php echo $msg; ?></div>

        <ol>
          <?php foreach ($hri_colloquia as $hri_colloquium): ?>
            <li>
              <form action="" method="post">
              <div class="row row-padding">  
                  <div class="label">
                    <label for="action" class="label pub-name-list">
                      <!-- enter date or tentative year -->
                      <em>
                        <?php 
                          if ($hri_colloquium['day'] != '')  { echo html($hri_colloquium['day']) . ', '; } 
                          else { echo html($hri_colloquium['tentative_year']) . ', '; }
                        ?>
                      </em><strong><?php htmlout($hri_colloquium['title']); ?></strong>
                      </label>

                    <div class="list-submit">
                      <input type="hidden" name="id" value="<?php echo $hri_colloquium['id']; ?>" />
                      <input type="submit" name="action" class="inline-edit" value="Edit" />
                      <input type="submit" name="action" class="inline-edit button2-list" value="Delete" />
                    </div><!-- end .inline-edit -->
                  </div> <!-- end .label -->
                </div> <!-- end .row.row-padding -->  
              </form>
            </li>
          <?php endforeach; ?>
        </ol>
        
          <p><a href= "<?php $path . 'webadmin/' ?>">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms.html.php'; ?>
  
  <!-- <div class="foot">
        <footer class="group">
            <div class="update">
              <?php //include.php
               /* $file = __FILE__;
                $lastmod = date("M d, Y @ h:ia", filemtime($file));
                echo "Last updated: " . $lastmod;*/
              ?>
            </div>
        <?php //include $path . 'includes/footer.html.php'; ?>
      </div> --><!--End of .foot -->
  </body>
</html>
