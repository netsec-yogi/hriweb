  <div class="feature-col feature-col-last sseminars">
  <!-- <div class="row"> -->

  <h2>आगामी सेमिनार / औपचारिक वार्तालाप </h2>
    <!-- <div class="horizontal_scroller"> 
         <div class="scrollingtext"> -->
      <ul>
        <?php foreach ($talks as $talk): ?>
          <li>
            <!--to diaplay the date  -->
            <strong> 
              <?php  echo html($talk['day'])  . ', '; ?>
            </strong>
            <!-- category -->
            <span class="journal_name"><?php htmlout($talk['category']); ?> </span> 

            <!-- talk title in bold with link to abstract if available -->
            <strong>
              <?php if (htmlout($talk['abs_url']) != '') { ?>
                <a target="_blank" href="<?php htmlpurifyout($talk['abs_url']); ?>" title="PDF file: opens in a separate tab."> 
                  <?php htmlpurifyout($talk['talk_title']) ?></a>
              <?php  } else { htmlpurifyout($talk['talk_title']); } ?> 
            </strong>
             
            <span>द्वारा </span>
            <!-- display speaker's name & affiliation -->
            <span class="authors"><?php echo html($talk['speaker_name']) . ', ' . html($talk['affiliation']); ?></span>
         </li>
      <?php endforeach; ?>

    </ul>


<!-- </div> --> <!-- end .row -->
