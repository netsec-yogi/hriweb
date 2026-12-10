<?php 
  $pagetitle = 'List of designations'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content group">
    
        <div class="main">

          <?php if(isset($_SESSION['success'])): ?>
            <div class="success-box">
              <p><?php htmlout($_SESSION['success']); ?></p>
            </div> <!-- end .success-box -->
            <div class="space15"></div> <!-- /.space15 -->
          <?php endif; ?>
          <h1 class="people">Manage Designation</h1>
           <p><a href="../../">Return to CMS home</a></p>
          <p><a href="?add">Add new designation</a></p>

          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th>Designation Name</th>
                    <th>Designation Rank</th>
                    <th colspan="2">Action</th>                    
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($designations as $designation): ?>
                    <tr>
                      <td></td>
                      
                      <td>
                        <?php 
                            htmlout($designation['designation_name']); 
                        ?>
                      </td>
                      <td>
                        <?php 
                            htmlout($designation['designation_rank']); 
                        ?>
                      </td>
                      <td> 
                        <form action="?" method="post">
                          <div class="inline-submit">                     
                            <input type="hidden" name="designation_id" value="<?php echo $designation['designation_id']; ?>">
                            <input type="submit" class="inline-button" name="action" value="Edit Details">
                          </div><!-- end .inline-submit -->
                        </form>
                      </td>
                      
                      <td>
                        <form action="?rank" method="post">
                          <div class="inline-submit">                     
                            <input type="hidden" name="designation_id" value="<?php htmlout($designation['designation_id']); ?>">
                            <input type="hidden" name="designation_name" value="<?php htmlout($designation['designation_name']); ?>">
                            <input type="hidden" name="designation_rank" value="<?php htmlout($designation['designation_rank']); ?>">
                            <input type="submit" class="inline-button" name="rank_action" value="Edit Hierarchy">
                          </div><!-- end .inline-submit -->
                        </form>
                      </td>
                    </tr>
                  
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div> <!-- end .table-container -->
          </div><!-- end .table-container-outer -->
          
          <p><a href="../../">Return to CMS home</a></p>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
    <?php include $path . 'includes/footer-cms.html.php'; ?>
  </body>
</html>
