<?php 
  $pagetitle = 'List Discipline Names (both in English and in Hindi)'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
      
        <div class="main">
          <h1>Manage Discipline</h1>
          <p><a href="../">Return to HRI CMS home</a></p>
          <!-- <p><a href="?add">Add new discipline</a></p> -->
          <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>
                  <tr>
                    <th></th>
                    <th colspan="2">Discipline Name (both English and Hindi)</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($disciplines as $discipline): ?>
                    <tr>
                      <td></td>
                      <form action="" method="post">
                        <td>
                          <?php 
                              htmlout($discipline['discipline_name']); 
                          ?>
                        </td>
                        <td>
                           <?php 
                              htmlout($discipline['discipline_name_hi']); 
                          ?>
                        </td>
                        <td> 
                          <div class="inline-submit">                     
                            <input type="hidden" name="discipline_id" value="<?php echo $discipline['discipline_id']; ?>">
                            <?php if (!isset($discipline['discipline_name_hi']) OR $discipline['discipline_name_hi'] == '') { ?>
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
