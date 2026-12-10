<?php 
  $pagetitle = 'List News';
  include_once $path . 'includes/head-admin-responsive.html.php'; 
?>
    <div class="container">      
      <div id="content" class="row row-padding content group">
        <div class="main">
	  <p><a href="/webadmin/">Return to CMS home</a></p>
          <h1>Search Results</h1>
          <div class="table-container-outer">
            <div class="table-container">
          
              <?php if (isset($news)): ?>
                <table class="list">
                  <tr>
                    <th></th>
                    <th>News Headlines</th>
                    <th>News Headlines in Hindi</th>
                    <th>Hindi Url (if any)</th>
                    <th>News Date</th>
                    <th>Action</th>
                  </tr>
                  <?php foreach ($news as $news_item): ?>
                  <tr>
                    <td></td>
                    <td><?php markdownout($news_item['news_title']); ?></td>
                    <td>
                      <?php 
                        if (isset($news_item['news_title_hi']))
                        {
                          htmlout($news_item['news_title_hi']); 
                        }
                        else 
                        {
                          echo '-';
                        }
                      ?>
                    </td>
                    <td>
                      <?php
                        if (isset($news_item['url_hi'])) 
                        {
                          markdownout($news_item['url_hi']); 
                        }
                        else 
                        {
                          echo '-';
                        }
                      ?>
                    </td>
                    <td><?php markdownout($news_item['news_date']); ?></td>
                    <td><?php markdownout($news_item['current_archive']); ?></td>
                    <td>
                      <form action="?" method="post">
                        <div class="inline-submit">
                          <input type="hidden" name="news_id" value="<?php
                              htmlout($news_item['news_id']); ?>">
                          <?php if(!isset($news_item['news_title_hi']) || ($news_item['news_title_hi'] == '')) { ?>
                            <input type="submit" class="inline-button" name="action" value="Translate">
                          <?php } else { ?>
                            <input type="submit" class="inline-button" name="action" value="Edit">
                          <?php } ?>
                        </div>
                      </form>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </table>
              <?php endif; ?>
              </div>
            </div>
            <p><a href="?">New search</a></p>

          </div><!--End of .main -->
        </div><!--End of .content, .group -->
      
      </div><!--End of .container -->
      
      <?php include $path . 'includes/footer-cms2.html.php'; ?>
    </body>
  </html>
