<?php 
  $pagetitle = 'List News';
  include $path . 'includes/head-admin-responsive.html.php'; ?>
    <div class="container">     
      <div class="content group">
        <div class="main">
	 <p><a href="/webadmin/">Return to CMS home</a></p>
          <p><a href="?">New search</a></p>
          <h1>Search Results</h1>
          <div class="table-container-outer">
            <div class="table-container">
          
              <?php if (isset($news)): ?>
                <table class="list">
                  <tr>
                    <th></th>
                    <th>News Headlines</th>
                    <th>News in Detail with Optional Content &amp; link URL</th>
                    <!-- <th>Optional Content</th>
                    <th>Link</th> -->
                    <th>News Date</th>
                    <th>News Status</th>
                    <th colspan="2">Action</th>
                  </tr>
                  <?php foreach ($news as $news_item): ?>
                  <tr valign="top">
                    <td></td>
                    <td class="description"><?php markdownout($news_item['news_title']); ?></td>
                    <td>
                      <p><strong><?php markdownout($news_item['news_content']); ?></strong></p>
                      <p><?php markdownout($news_item['news_content2']); ?></p>
                      <em><a target="_blank" href="<?php markdownout($news_item['url']); ?>">
                        <?php markdownout($news_item['url']); ?></a></em>
                    </td>
                    <!-- <td><?php //markdownout($news_item['news_content2']); ?></td>
                    <td><a target="_blank" href="<?php //markdownout($news_item['url']); ?>">
                      <?php //markdownout($news_item['url']); ?></a></td> -->
                    <td class="date"><?php markdownout($news_item['news_date']); ?></td>
                    <td><?php markdownout($news_item['current_archive']); ?></td>
                    <td>
                      <form action="?" method="post">
                        <div>
                          <input type="hidden" name="news_id" value="<?php
                              htmlout($news_item['news_id']); ?>">
                          <input type="submit" class="inline-button" name="action" value="Edit">
                        </div>
                      </form>
                    </td>
                    <td>
                        <form action="?" method="post">
                        <div>
                          <input type="hidden" name="news_id" value="<?php
                              htmlout($news_item['news_id']); ?>">
                          <input type="submit" class="inline-button" name="action" value="Delete">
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
            <!--<p><a href="/webadmin/">Return to JMS home</a></p>-->
          </div><!--End of .main -->
        </div><!--End of .content, .group -->
      
      </div><!--End of .container -->
      <?php include $path . 'includes/footer-cms2.html.php'; ?>
      
    </body>
  </html>
