<?php 
  $pagetitle = 'List of Speakers'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content group">
    
        <div class="main">
          <h1 class="people">Manage Speakers</h1>
           <p><a href="../">Return to CMS home</a></p>
          <p><a href="?add">Add new Speaker</a></p>

          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th>Name of the Speaker</th>
                    <th colspan="2">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($speakers as $speaker): ?>
                    <tr>
                      <td></td>
                      
                      <td>
                          <?php 
                              htmlout($speaker['name']); 
                          ?>
                      </td>
                      <td> 
                        <form action="" method="post">
                          <div class="inline-submit">                     
                            <input type="hidden" name="speaker_id" value="<?php echo $speaker['speaker_id']; ?>">
                            <input type="submit" class="inline-button" name="action" value="Edit">
                          </div><!-- end .inline-submit -->
                        </form>
                      </td>
                      
                      <td>
                        <form action="" method="post">
                          <div class="inline-submit">                     
                            <input type="hidden" name="speaker_id" value="<?php echo $speaker['speaker_id']; ?>">
                            <input type="submit" class="inline-button" name="action" value="Delete">
                          </div><!-- end .inline-submit -->
                        </form>
                      </td>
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
