<?php  
	
  $path = '/var/www/htdocs/'; 

	// include_once $path . '_includes/helpers.inc.php';
?>
<!-- <section> -->
	<!-- <p>
		Following is the list of publications in Mathematics by HRI members.
	</p> -->
	<h3><?php echo $section_title; ?></h3>

	<div class="table-container-outer">
		<!-- <div class="table-container-fade"></div> -->
		<div class="table-container">
			<table class="list">
				<thead>
					<tr>
						<th></th>
						<th>Author(s) / Collaborator(s) from HRI</th>
						<th>Other Collaborators</th>
						<th>Title</th>
						<th>Name of the Journal</th>
						<th>Year of Publication</th>
					</tr>
				</thead>
				
				<tbody>
				<!-- display names of authors, title of publication, Name of the journal etc., and year -->
				<?php 

					foreach ($preprints as $preprint): 
					
						echo '<tr><td></td><td><strong>';
						htmlout($preprint['author_names']); 
						echo '</strong></td><td> ';
						//check for other authors
						if (!empty($preprint['other_authors'])) 
						{
							//includes their names too
							
							htmlout($preprint['other_authors']); 
							echo '</td>';
						} 
						else  { echo '-</td>'; }

						echo '<td>';
							 
						//display title with hyperlink if available 

						if (!empty($preprint['arxiv_url']) || $preprint['link_url']) 
						{
							echo '<a href="';
							//use archive or journal link whichever is available
							
							if (!empty($preprint['arxiv_url']) && $preprint['link_url'])
							{
								//choose journal link
								htmlout($preprint['link_url']);
							} 
							
							elseif (empty($preprint['arxiv_url'])) { echo $preprint['link_url']; } 

							else { htmlout($preprint['arxiv_url']); } 

							echo '">'; 
							htmlout($preprint['pub_title']); 
							echo '</a></td>';
								
						} 
						else 
						{
							//simply display the title 
							htmlout($preprint['pub_title']); 
							echo '</td>';
						}

						echo '<td>';
						//link to archive
						if (!empty($preprint['arxiv_id'])) 
						{
							htmlout($preprint['arxiv_id']); 
							echo ' ';
						}

						//link to journal
						if (!empty($preprint['journal_name'])) 
						{
							htmlout($preprint['journal_name']); 
						} 
						else { echo '-'; }

						echo '</td><td>';
						htmlout($preprint['pub_year']);

						/*echo ' - ';
						htmlout($preprint['Top5']);*/
						echo '</td></tr>';
				
					endforeach; ?>
				
				</tbody>
			</table>

		</div><!--end .table-container-->
	</div><!--end .table-container-outer-->
	
<!-- </section> -->


