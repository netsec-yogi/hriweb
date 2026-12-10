<!-- <div class="feature-col"> -->

		<h2>हाल का आयोजन</h2>
		  <ul>
<?php foreach ($recent_events_hi as $recent_event_hi):?>
<li>
		              <!-- to diaplay the date -->
<?php echo html($recent_event_hi['start_date']).' to '.html($recent_event_hi['end_date']).', ';?>
<!-- display the event title in bold face with or without hyperlink -->
<?php if (trim($recent_event_hi['meeting_url']) != '') {?>
				<strong><a target="_blank" href="<?php htmlout($recent_event_hi['meeting_url']);?>">
	<?php htmlout($recent_event_hi['meeting_name_hi']);?></a>.</strong>

	<?php } else {?>
			<strong><?php htmlout($recent_event_hi['meeting_name_hi']);?>.</strong>
	<?php }?>
<!-- display description if needed -->

<?php if ($recent_event_hi['description_hi'] != ''):?>

		<span class="FontColor3"><?php htmlpurifyout($recent_event_hi['description_hi']);?></span>

<?php endif;?></li>

<?php endforeach;?>
</ul>


		  <p class="more"><a href="/events/">More Events &gt;
		&gt;
		</a></p>

	</div>
</div> <!-- end .row -->
