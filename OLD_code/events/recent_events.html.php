<!-- <div class="feature-col"> -->

		<h2>Recent Events</h2>
		  <ul>
<?php foreach ($recent_events as $recent_event):?>
<li>
		              <!-- to diaplay the date -->
<?php echo html($recent_event['start_date']).' to '.html($recent_event['end_date']).', ';?>
<!-- display the event title in bold face with or without hyperlink -->
<?php if (trim($recent_event['meeting_url']) != '') {?>
					<strong><a target="_blank" href="<?php htmlout($recent_event['meeting_url']);?>">
	<?php htmlout($recent_event['meeting_name']);?></a>.</strong>

	<?php } else {?>
					<strong><?php htmlout($recent_event['meeting_name']);?>.</strong>

	<?php }?>
<!-- display description if needed -->
<?php if ($recent_event['description'] != ''):?>

		<span class="FontColor3"><?php htmlpurifyout($recent_event['description']);?></span>

<?php endif;?></li>

<?php endforeach;?>
</ul>


		  <p class="more"><a href="/events/">More Events &gt;
		&gt;
		</a></p>

	</div>
</div> <!-- end .row -->
