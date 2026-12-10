<div class="pub"></div><h3>Selected Publications: </h3>
<ol>
	<?php foreach ($publications as $publication): ?>
	<?php 
			$publication_id = html(trim($publication['publication_id'])); 
			$pub_title = htmlpurify(trim($publication['pub_title']));
			$arxiv_id = html(trim($publication['arxiv_id'])); 
			$arxiv_url = html(trim($publication['arxiv_url'])); 
			$journal_name = html(trim($publication['journal_name']));  
			$link_url = html(trim($publication['link_url'])); 
			$preprint_pub = html(trim($publication['preprint_pub']));
			$pub_year = html(trim($publication['pub_year']));
			$top5 = html(trim($publication['top5']));	
	?>
	<li>
		<!-- publications title -->
		<strong>
			<?php if (isset($link_url) and $link_url != '') { ?>
			<a target="_blank" href="<?php htmlout($link_url); ?>" title="Link will open in new tab"><?php echo $pub_title; ?></a> 
			<?php 
				} 
				else 
				{ 
					echo $pub_title;
				}
			?>
		</strong> by

		<!-- authors of hri -->
		<?php include 'pub_authors_collaborators.inc.php'; ?>

		<span class="authors">
			<?php echo ' ' . $authors_hri; ?>

			<?php 
				if(isset($author_others) and $author_others != '') 
				{
					echo ', ' . $author_others;
				}	
			?>
		</span>

		<!-- preprint/published -->
		<?php 
			if($preprint_pub == 'preprint' or $preprint_pub == 'to appear') 
			{
				echo ' ' . $preprint_pub;
			}
		?>

		<!-- journal name -->
		<?php if(isset($journal_name) and $journal_name != ''): ?>

			<span class="journal_name"><?php echo ' '. html($journal_name); ?></span>
		<?php endif; ?>

		<!-- arxiv -->
		<?php 
			if (isset($arxiv_id) and $arxiv_id != '')
			{
				if (isset($arxiv_url) and $arxiv_url != '') 
				{
		?>
					<em>arXiv: <a target="_blank" href="<?php htmlout($arxiv_url); ?>" title="Link will open in new tab"><?php htmlout($arxiv_id); ?></a></em>
			<?php
				}
				else 
				{
			?>
					<em><?php htmlout($arxiv_id); ?></em>
		<?php
				}
			} 

		?>

		<!-- publication year -->
		<?php htmlout($pub_year); ?>

	</li>

	<?php endforeach; ?>
</ol>

<p class="error-box">
	The order of authors in above list of selected publications is NOT the same as in the ACTUAL publication.
</p>

