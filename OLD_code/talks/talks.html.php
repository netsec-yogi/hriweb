<div class="feature-col feature-col-last seminars">
  <!-- <div class="row"> -->

  <h2>Upcoming Seminars/Colloquia</h2>
    <!-- <div class="horizontal_scroller">
         <div class="scrollingtext"> -->
      <ul>
<?php foreach ($talks as $talk):?>
<li>
    <!--to diaplay the date  -->
    <strong>
<?php echo html($talk['day']).', ';?>
    </strong>

    <!-- category -->
    <span class="journal_name"><?php htmlout($talk['category']);?></span>

    <!-- talk title in bold with link to abstract if available -->
    <strong>
<?php if ($talk['abs_url'] != '') {?>
							<a target="_blank" href="<?php htmlpurifyout($talk['abs_url']);?>"
												title="PDF file: opens in a separate tab.">
	<?php htmlpurifyout($talk['talk_title']);?>
	</a>
	<?php
} else {
	htmlout($talk['talk_title']);
}
?>
</strong>

    <span>by </span>

    <!-- display speaker's name & affiliation -->
    <span class="authors">
<?php htmlout($talk['speaker_name']).', '.htmlout($talk['affiliation']);?>
</span>
</li>
<?php endforeach;?>
</ul>


<!-- </div> --> <!-- end .row -->
