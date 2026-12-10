<?php 
  $pagetitle = 'List of affiliaions'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content group">
    
        <div class="main">
          <h1 class="people">Manage affiliation</h1>
           <p><a href="../">Return to CMS home</a></p>
          <p><a href="?add">Add new affiliation</a></p>

          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th>affiliation Name</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($affiliaions as $affiliation): ?>
                    <tr>
                      <td></td>
                      <form action="" method="post">
                        <td>
                          <?php 
                              htmlout($affiliation['affiliation_name']); 
                          ?>
                        </td>
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="aff_id" value="<?php echo $affiliation['aff_id']; ?>">
                            <input type="submit" class="inline-button" name="action" value="Edit">
                          </div><!-- end .inline-submit -->
                        </td>
                      </form>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div> <!-- end .table-container -->
          </div><!-- end .table-container-outer -->
          
          <p><a href="../">Return to CMS home</a></p>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
    <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
