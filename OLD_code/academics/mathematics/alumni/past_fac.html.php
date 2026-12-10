<!-- start math past fac-->
<h3><a href="#<?php echo $id; ?>"><?php echo $section_title; ?></a></h3>
<!-- <div id="<?php //echo $id; ?>"> -->
<?php include 'alumni-thead.inc.html.php'; ?>	

 <?php // include 'retired_fac_static.html.php'; ?> 
			
	<section>
<!--		<h1 class="people">Past Faculty</h1>		--->	
	<?php foreach ($math_pastfacs as $math_pastfac): ?>
		<tr>
			<td></td><td>
			<!-- Names -->
			<?php htmlout(trim($math_pastfac['name'])); ?>
			</td>
			<!-- current affiliation -->


<!--- BEGIN commented on 3-8-2020 to remove current affilaition
			<td>
				<?php 
					//check current designation and affiliation exists, else display '--'
					if (trim($math_pastfac['desig']) == '' && trim($math_pastfac['affiliation']) == '') { echo '-'; }
					//designation 
					if (trim($math_pastfac['desig'] != ''))
					{	
						echo html(trim($math_pastfac['desig'])) . ' ';
					}
					//affiliation
					if (trim($math_pastfac['affiliation']) != '')
					{
						echo html(trim($math_pastfac['affiliation'])) . ', ';
					}
					else { echo '-'; }
					//place
					if (trim($math_pastfac['place']) != '') 
					{
						htmlout(trim($math_pastfac['place']));
					}
					if (trim($math_pastfac['country']) != 'India' && trim($math_pastfac['country']) != '') 
					{
						echo ', ' . html(trim($math_pastfac['country']));
					}
				?>
			</td>


END commented on 3-8-2020 to remove current affilaition ----->

			<!-- duration -->
			<td>
				<?php  
					if ($math_pastfac['start_year'] != '' && $math_pastfac['end_year'] != '' ) 
					{
						echo html($math_pastfac['start_year']) . ' - ' .html($math_pastfac['end_year']);
					} 
					else { echo '-'; }
				?>
			</td>
		</tr>
	<?php endforeach; ?>
<?php include 'alumni-end-table.inc.html.php'; ?>
</section>

