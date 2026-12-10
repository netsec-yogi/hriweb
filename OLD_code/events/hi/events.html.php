  <h2>आने वाले कार्यक्रम</h2>
  <ul>
    <?php foreach ($events as $event): ?>
              
            <li>
              <!-- to diaplay the date -->
              <?php echo html($event['start_date']) . ' to ' . html($event['end_date']) . ', ' ; ?> 

              <!-- display the event title in bold face with or without hyperlink -->
	      <?php if (trim($event['meeting_url']) != '') { ?>
                  <strong><a target="_blank" href="<?php htmlout($event['meeting_url']); ?>">
		     <?php htmlout($event['meeting_name']); ?></a>.</strong> 
              
              <?php } else { ?>
                <strong><?php htmlout($event['meeting_name']); ?>.</strong> 
                
              <?php } ?>  

              <!-- display description if needed -->

              <?php if ($event['description'] != ''): ?>
                
                <span class="FontColor3"><?php htmlpurifyout($event['description']); ?></span>
                
              <?php endif; ?>              
            </li> 
            
          <?php endforeach; ?>
  </ul>
   <p class="more"><a href="/events/hi/">अतिरिक्त आयोजन &gt;&gt;</a></p>
</div>
</div> <!-- end .row -->
