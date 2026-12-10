<?php 
  $pagetitle = 'List designation Names (both in English and in Hindi)'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
      
        <div class="main">
          <h1>Manage Designation</h1>
          <p><a href="../">Return to HRI CMS home</a></p>
          <!-- <p><a href="?add">Add new designation</a></p> -->
          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th colspan="2">Designation Name (both English and Hindi)</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($designations as $designation): ?>
                    <tr>
                      <td></td>
                      <form action="" method="post">
                        <td>
                          <?php 
                              htmlout($designation['designation_name']); 
                          ?>
                        </td>
                        <td>
                           <?php 
                              htmlout($designation['designation_name_hi']); 
                          ?>
                        </td>
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="designation_id" value="<?php echo $designation['designation_id']; ?>">
                            <?php if (!isset($designation['designation_name_hi']) OR $designation['designation_name_hi'] == '') { ?>
                              <input type="submit" name="action" class="submit-button" value="Translate">
                            <?php } else { ?>
                              <input type="submit" name="action" class="submit-button" value="Edit">
                            <?php } ?>
                          </div><!-- end .inline-submit -->
                        </td>
                      </form>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div> <!-- end .table-container -->
          </div><!-- end .table-container-outer -->

          
        </div><!-- end .main -->
      
      </div><!-- end .content -->
  </div><!--End of .container -->
  
    <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
