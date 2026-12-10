<!-- start matha past pdf-->
<h3><a href="#math-pastpdf"><?php echo $section_title; ?></a></h3>
<!-- <div id="math-pastpdf"> -->
<?php include 'alumni-thead.inc.html.php'; ?>	
		
<?php foreach ($math_pastpdfs as $math_pastpdf): ?>
	<tr>
		<td></td><td>
		<!-- Names -->
		<?php htmlout(trim($math_pastpdf['name'])); ?>
		</td>
		<!-- current affiliation -->
		<td>
			<?php 
				//check current designation and affiliation exists, else display '--'
				if (trim($math_pastpdf['desig']) == '' && trim($math_pastpdf['affiliation']) == '') { echo '-'; }
				//designation 
				if (trim($math_pastpdf['desig'] != ''))
				{	
					echo html(trim($math_pastpdf['desig'])) . ' ';
				}
				//affiliation
				if (trim($math_pastpdf['affiliation']) != '')
				{
					echo html(trim($math_pastpdf['affiliation'])) . ', ';
				}
				else { echo '-'; }
				//place
				if (trim($math_pastpdf['place']) != '') 
				{
					htmlout(trim($math_pastpdf['place']));
				}
				if (trim($math_pastpdf['country']) != 'India' && trim($math_pastpdf['country']) != '') 
				{
					echo ', ' . html(trim($math_pastpdf['country']));
				}
			?>
		</td>
		<!-- duration -->
		<td>
			<?php  
				if ($math_pastpdf['start_year'] != '' && $math_pastpdf['end_year'] != '' ) 
				{
					echo html($math_pastpdf['start_year']) . ' - ' .html($math_pastpdf['end_year']);
				} 
				else { echo '-'; }
			?>
		</td>
	</tr>
<?php endforeach; ?>
<?php include 'alumni-end-table.inc.html.php'; ?>
