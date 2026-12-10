<ul>
  <?php foreach ($talks_discipline as $talk_discipline): ?>
    <li>
      <!--to diaplay the date  -->
      <strong> 
        <?php  echo html($talk_discipline['day'])  . ', '; ?>
      </strong>
      <!-- category -->
      <span class="journal_name"><?php htmlout($talk_discipline['category']); ?> </span> 

      <!-- talk title in bold with link to abstract if available -->
      <strong>
        <?php if (htmlout($talk_discipline['abs_url']) != '') { ?>
          <a target="_blank" href="<?php htmlout($talk_discipline['abs_url']); ?>" title="PDF file: opens in a separate tab."> 
            <?php htmlout($talk_discipline['talk_title']) ?></a>
        <?php  } else { htmlout($talk_discipline['talk_title']); } ?> 
      </strong>
       
      <span>by </span>
      <!-- display speaker's name & affiliation -->
      <span class="authors"><?php echo html($talk_discipline['speaker_name']) . ', ' . html($talk_discipline['affiliation']); ?></span>
    </li>
  <?php endforeach; ?>

</ul>

