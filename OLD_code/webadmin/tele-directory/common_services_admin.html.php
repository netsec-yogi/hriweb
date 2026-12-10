<?php 
  $pagetitle = 'HRI Direct/EPABX/Fax Numbers'; 
  include $path . 'includes/head-admin-responsive.html.php';
  // include $path . '_includes/helpers.inc.php';
  date_default_timezone_set('Asia/Kolkata');
?>
  
  <div class="container">
    <div id="content"  class="content row row-padding group">
      
      <div class="main">
        <p><a href= "/webadmin/">Return to CMS home</a></p>
	<p><a href= "../">Go to previous page</a></p>
        <h1 class="people"><?php echo $pageTitle; ?></h1>
        <p><a href="?add">Add new </a></p>

        <?php if (isset($_SESSION['msg'])): ?>
          <div class="purple-box"><p><?php echo $msg; ?></p></div>
          <div class="space15"></div>
        <?php endif; ?>

        
        <div class="table-container-outer">
          <!-- <div class="table-container-fade"> -->
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Name</th>
                  <th>Phone Numbers</th>
                  <th>Created Details</th>
                  <th class="name">Last Updated Details</th>
                  <th colspan="2">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($hri_numbers as $hri_number): ?>
                <tr>
                  <td></td>
                  <td>
                    <?php htmlpurifyout($hri_number['common_service']); ?>
                  </td>
                  <td>
                    <?php htmlpurifyout($hri_number['telephone']); ?>
                  </td>
                  <td>
                    <?php if (htmlpurify($hri_number['entered_by']) != ''): ?>
                    
                        <em><?php htmlpurifyout($hri_number['entered_by']); ?></em> on 
                        <em><?php htmlout($hri_number['entered_date']); ?></em> at 
                        <em><?php htmlout($hri_number['entered_time']); ?></em>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if(htmlpurify($hri_number['last_updated_by']) != ''): ?>
                      <em><?php htmlpurifyout($hri_number['last_updated_by']); ?></em> on 
                      <em><?php htmlout($hri_number['last_updated_date']); ?></em> at 
                      <em><?php htmlout($hri_number['last_updated_time']); ?></em>
                    <?php endif; ?>
                  </td>
                  <td>
                    <form method="post">
                      <input type="hidden" name="id" value="<?php echo $hri_number['id']; ?>" />
                      <input type="submit" name="action" class="inline-edit" value="Edit" />
                    </form>
                  </td>
                  <td>
                    <form method="post">
                      <input type="hidden" name="id" value="<?php echo $hri_number['id']; ?>" />
                      <input type="submit" name="action" class="inline-edit" value="Delete" />
                    </form>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <!-- /.list -->
          </div>
            <!-- /.table-container -->
          <!-- </div> -->
            <!-- /.table-container-fade -->
        </div>
        <!-- /.table-container-outer -->
        
        
        <p><a href= "/HRI-official/test2/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
