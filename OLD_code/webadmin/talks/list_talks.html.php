<?php 
  $pagetitle = 'List of talks'; 
  include $path . 'includes/head-admin-responsive.html.php';
  // include $path . '_includes/helpers.inc.php';
?>
  
  <div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
         <p><a href= "/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php echo $pageTitle; ?></h1>
        <p><a href="?add">Add new </a></p>

        <div class="msg"><?php echo $msg; ?></div>

        <ol>
          <?php foreach ($talks as $talk): ?>
            <li>
              <form action="" method="post">
              <div class="row row-padding">  
                  <div class="label">
                    <label for="action" class="label pub-name-list">
                      <!-- enter date or tentative year -->
                      <em>
                        <?php 
                          if ($talk['day'] != '' and $talk['day'] != '00-00-0000')  { echo html($talk['day']) . ', '; } 
                          else { echo html($talk['tentative_year']) . ', '; }
                        ?>
                      </em><strong><?php htmlpurifyout($talk['title']); ?></strong>
                      </label>

                    <div class="list-submit">
                      <input type="hidden" name="id" value="<?php echo $talk['id']; ?>" />
                      <input type="submit" name="action" class="inline-edit" value="Edit" />
                      <input type="submit" name="action" class="inline-edit button2-list" value="Delete" />
                    </div><!-- end .inline-edit -->
                  </div> <!-- end .label -->
                </div> <!-- end .row.row-padding -->  
              </form>
            </li>
          <?php endforeach; ?>
        </ol>
        
          <p><a href= "/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
