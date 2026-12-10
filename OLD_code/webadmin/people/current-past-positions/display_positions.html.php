<?php 
  $pagetitle = $pageTitle; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    
  <div class="container">
    <div id="content"  class="content row row-padding group">
      <div class="main">
        <h1 class="people"><?php echo $pagetitle; ?></h1>
        <?php if (isset($msg)): ?>
          <div class="success-box">
            <p><?php htmlout($msg); ?></p>
          </div><!-- end .success-box -->
          <div class="space15"></div>
        <?php endif; ?>

	<?php if (isset($_SESSION['response_msg'])): ?>
          <div class="error-box">
            <p><?php htmlout($_SESSION['response_msg']); ?></p>
          </div><!-- end .error-box -->
          <div class="space15"></div>
        <?php endif; ?>
        
        <!-- to add new designation -->
        <form class="inline-form" action="" method="post">
          <input type="hidden" name="id" value="<?php htmlout($_REQUEST['id']); ?>">
          <input type="submit" name="action" value="Add new designation" />
        </form>

        <div class="table-container-outer">
          <div class="table-container">
            <table class="list">
              <thead>
                <tr>
                  <th></th>
                  <th>Designation Name</th>
                  <th>From (start date)</th>
                  <th>To (till date)</th>
                  <th>Status(Current, Past etc.)</th>
                  <th colspan="2">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($desigs as $designation): ?>
                  <tr>
                    <td></td>
                    <td><?php htmlout($designation['designation']); ?></td>
                    <td><?php htmlout($designation['start_date']); ?></td>
                    <td><?php htmlout($designation['till_date']); ?></td>
                    <td><?php htmlout($designation['mem_status']); ?></td>
                    <td> 
                      <form action="" method="post">
                        <div class="inline-submit"> 
                          <input type="hidden" name="id" value="<?php echo $designation['id']; ?>">
                          <input type="hidden" name="designation_id" value="<?php echo $designation['designation_id']; ?>">
                          <input type="submit" name="action" class="submit-button" value="Edit Details">
                        </div><!-- end .inline-submit -->
                      </form>
                    </td>
                    <td>
                      <form action="" method="post">
                        <div class="inline-submit"> 
                          <input type="hidden" name="id" value="<?php echo $designation['id']; ?>">
                          <input type="hidden" name="designation_id" value="<?php echo $designation['designation_id']; ?>">
                          <input type="submit" name="action" class="submit-button" value="Delete">
                        </div><!-- end .inline-submit -->
                      </form>
                    </td>
                  </tr>
                
                <?php endforeach; ?>
              </tbody>
            </table>
          </div> <!-- end .table-container -->
        </div><!-- end .table-container-outer -->
          
        <p><a href="../admin_members/">Go to previous page</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  <!-- div class="foot">
    <footer>
      <div class="update"> 
      <?php //include '../../includes/inc/update.inc.php'; ?>
        </div>

      <?php //include '../../includes/footer.html.php'; ?> -->
  </body>
</html>
