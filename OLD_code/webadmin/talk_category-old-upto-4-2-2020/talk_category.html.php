<?php 
  $pagetitle = 'Log In'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div class="content group">
    
        <div class="main">
          <h1 class="people">Manage Talk Category</h1>
           <p><a href="../">Return to CMS home</a></p>
          <p><a href="?add">Add new talk category</a></p>

          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th>Talk Category Name</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($talk_categories as $talk_category): ?>
                    <tr>
                      <td></td>
                      <form action="" method="post">
                        <td>
                          <?php 
                              htmlpurifyout($talk_category['talk_category_name']); 
                          ?>
                        </td>
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="talk_category_id" value="<?php echo $talk_category['talk_category_id']; ?>">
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
  
    <?php include $path . 'includes/footer-cms.html.php'; ?>
  </body>
</html>
