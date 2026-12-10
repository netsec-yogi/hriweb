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

					foreach ($conf_proceedings as $publication): 
					
						echo '<tr><td></td><td><strong>';
						htmlout($publication['author_names']); 
						echo '</strong></td><td> ';
						//check for other authors
						if (!empty($publication['other_authors'])) 
						{
							//includes their names too
							
							htmlout($publication['other_authors']); 
							echo '</td>';
						} 
						else  { echo '-</td>'; }

						echo '<td>';
							 
						//display title with hyperlink if available 

						if (!empty($publication['arxiv_url']) || $publication['link_url']) 
						{
							echo '<a href="';
							//use archive or journal link whichever is available
							
							if (!empty($publication['arxiv_url']) && $publication['link_url'])
							{
								//choose journal link
								htmlout($publication['link_url']);
							} 
							
							elseif (empty($publication['arxiv_url'])) { echo $publication['link_url']; } 

							else { htmlout($publication['arxiv_url']); } 

							echo '">'; 
							htmlout($publication['pub_title']); 
							echo '</a></td>';
								
						} 
						else 
						{
							//simply display the title 
							htmlout($publication['pub_title']); 
							echo '</td>';
						}

						echo '<td>';
						//link to archive
						if (!empty($publication['arxiv_id'])) 
						{
							htmlout($publication['arxiv_id']); 
							echo ' ';
						}

						//link to journal
						if (!empty($publication['journal_name'])) 
						{
							htmlout($publication['journal_name']); 
						} 
						else { echo '-'; }

						echo '</td><td>';
						htmlout($publication['pub_year']);

						/*echo ' - ';
						htmlout($publication['Top5']);*/
						echo '</td></tr>';
				
					endforeach; ?>
				
				</tbody>
			</table>

		</div><!--end .table-container-->
	</div><!--end .table-container-outer-->
	
<!-- </section> -->


