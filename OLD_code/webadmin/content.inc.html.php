<?php  
	
	$path = getcwd() . '/../';
	include '/usr/src/_includes/db.inc.php';
	include $path . 'includes/head-admin-responsive.html.php'; 
?>	
<div class="container">
	<div class="content group">
		<div class="main">
			<h1>HRI CONTENT MANAGEMENT SYSTEM</h1>
			<?php foreach ($user as $username): ?>
			<h2>Name <?php htmlout($username['name']); ?></h2>
					
			<p>Click on one of the following links to edit/update the details:</p>
			<ol>		
						
				<?php if (userHasRole('Account Administrator')): ?>
					<li>
						<a href="designation/">Manage Designation</a>
						<form action="" method="post">
							<input type="hidden" value="<?php htmlout($username['id']); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<li>
						<a href="designation/admin_designation/">Manage Admin Designation</a>
						<form class="inline-form" action="" method="post">
							<?php $id = $_SESSION['id']; ?>
							<input type="hidden" value="<?php 
htmlout($id); ?>" />
							<input type="hidden" value="<?php 
htmlout($username['name']); ?>">
						</form>
					</li>
					<li>
						<a href="designation_parent/">Manage Designation 
Parent</a>
						<form action="" method="post">
							<input type="hidden" value="<?php htmlout($username['id']); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<li>
						<a href="discipline/">Manage Discipline</a>
						<form action="" method="post">
							<input type="hidden" value="<?php htmlout($username['id']); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<!--<li>
						<a href="math_subgp/">Manage Subgroups in Mathematics</a>
						<form action="">
							<input type="hidden" value="<?php htmlout($username['id']); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<li>
						<a href="phy_subgp/">Manage Subgroups in Physics</a>
						<form action="">
							<input type="hidden" value="<?php htmlout($username['id']); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>-->
					<!--<li>
						<a href="tenders/">Manage Tenders</a>
						<form action=""><input type="hidden" value="<?php htmlout($username['id']); ?>" />
						<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>-->
					<li>
                                                <a href="talks/">Manage Talks</a>
                                                <form class="inline-form" action="" method="post">
                                                        <input type="hidden" value="<?php htmlout($id); ?>" />
                                                        <input type="hidden" value="<?php htmlout($username['name']); ?>" />
                                                </form>
                                        </li>
					<li>
						<a href="talk_category/">Manage Talk Category</a>
						<form class="inline-form" action="" method="post">
							<input type="hidden" value="<?php htmlout($id); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<li>
						<a href="users/">Manage Users</a>
						<form action=""><input type="hidden" value="<?php htmlout($username['id']); ?>" />
						<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>		
					</li>
					<li>
						<a href="people/admin_members/">Manage Admin &amp; 
Technical Members (all)</a>
						<form class="inline-form" action="">
						<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<?php endif; ?>

					<!-- Profile Editor -->
					<?php //if (userHasRole('Profile Editor')): ?> 
							<!-- <li><a href="people/">Manage People</a></li> -->
					<?php //endif; ?>
					<!-- people editor -->
				       
					<?php if (userHasRole('People Editor')): ?>
					    <li><a href="people/">Manage People (all)</a>
					        <form class="inline-form" action="">
						    <?php $id = $_SESSION['id']; ?>
						    <input type="hidden" value="<?php htmlout($id); ?>" />
						    <input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					    </li>
					<?php endif; ?>
					
					<!-- Adjunct Faculty Editor -->
					<?php if (userHasRole('People Editor')): ?>
                                            <li><a href="people/adjunct-fac/">Manage Adjunct Faculty (Current &amp; 
Past)</a>
                                                <form class="inline-form" action="">
                                                    <?php $id = $_SESSION['id']; ?>
                                                    <input type="hidden" value="<?php htmlout($id); ?>" />
                                                    <input type="hidden" value="<?php htmlout($username['name']); ?>">
                                                </form>
                                            </li>
                                        <?php endif; ?>

					<!-- Alumni Editor -->
						 <?php if (userHasRole('Past Members Editor')): ?>
					<li>
								<a href="people/alumni_past/">Manage Alumni and Past Members</a> <br />
			       <a href="affiliation/">Manage Affiliation of Alumni and Past Members</a>	
								<form class="inline-form" action="">
									<?php $id = $_SESSION['id']; ?>
									<input type="hidden" value="<?php htmlout($id); ?>" />
									<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</form>
							</li>
						<?php endif; ?>
					<!-- Publication Editor -->
					<?php if (userHasRole('Publication Editor')): ?>
							<li>
								<a href="publications/">Manage Publications</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
							<li>
								<a href="profile/">Manage Academic Profiles</a>
								<?php $id = $_SESSION['id']; ?>
								<input type="hidden" value="<?php htmlout($id); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
					<?php endif; ?>
					
					<!-- Profile Publication Editor -->
					<?php if (userHasRole('Profile Publication Editor')): ?>
							<li>
								<!-- <a href="publications/<?php //htmlout($username['email']) ?>">Manage Publications of <?php //htmlout($username['name']); ?></a> -->
								<form action="publications/list_publications/" method="post">
									<?php $id = $_SESSION['id']; ?>
									<input type="hidden" name="id" value="<?php htmlout($id); ?>" />
									<!-- <input type="hidden" value="<?php //htmlout($username['name']); ?>"> -->
									<input type="submit" class="new" name="action" value="Manage Publications" />
								</form>
							</li>
							<li>
								<!-- <a href="publications/<?php //htmlout($username['email']) ?>">Manage Publications of <?php //htmlout($username['name']); ?></a> -->
								<form class="inline-form" action="profile/list_profile/" method="post">
									<?php $id = $_SESSION['id']; ?>
									<input type="hidden" name="id" value="<?php htmlout($id); ?>" />
									<!-- <input type="hidden" value="<?php //htmlout($username['name']); ?>"> -->
									<input type="submit" class="new" name="action" value="Manage Academic Profile" />
								</form>
							</li>
					<?php endif; ?>
					
					<!-- Cluster Editor -->
					<?php if (userHasRole('Cluster Editor')): ?> 
							<li>
								<a href="publications/list_publications/cluster">Manage Publications using Cluster Facility</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
					<?php endif; ?>

					<!-- News Editor -->
					<?php if (userHasRole('News Editor')): ?>
					<li>
						<a href="news/">Manage News</a>
						<form action="news/" method="post">
						<input type="hidden" value="<?php htmlout($username['id']); ?>" />
						<input type="hidden" value="<?php htmlout($username['name']); ?>">
						</form>
					</li>
					<?php endif; ?>

					<!-- Telephone Directory Editor -->
					<?php if (userHasRole('Telephone Directory Editor')): ?>
					<li>
						<a href="tele-directory/">Manage Telephone Directory</a>
						<?php $id = $_SESSION['id']; ?> 
							<input type="hidden" value="<?php htmlout($id); ?>" />
							<input type="hidden" value="<?php htmlout($username['name']); ?>">
					</li>
					<?php endif; ?>

					<!-- Site Administrator -->
					<?php if (userHasRole('Site Administrator')): ?>
							<li>
								<a href="tables/ ?>">Manage Tables</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
					<?php endif; ?>

					<!-- Content Editor -->
					<?php if (userHasRole('Content Editor')): ?> 
							<li>
								<a href="content/">Manage Static Contents</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
					<?php endif; ?>

					<!-- Hindi Translator -->
					<?php if (userHasRole('Hindi Translator')): ?> 
							<!-- <li>
								<a href="hi/">Manage Hindi Contents</a>
								<input type="hidden" value="<?php //htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php //htmlout($username['name']); ?>">
							</li>
							<li>
								<a href="hi/content_hi">Manage Content in Hindi</a>
								<input type="hidden" value="<?//php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?//php htmlout($username['name']); ?>">
							</li> -->
							<li>
								<a href="hi/news_hi">Manage News in Hindi</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
							<li>
								<a href="hi/designation_hi">Manage Designation in Hindi</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
							<li>
								<a href="hi/discipline_hi">Manage discipline in Hindi</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
							<li>
								<a href="hi/people_hi">Manage Names of People (Current)</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
						<!-- 	<li>
								<a href="hi/people_past_hi">Manage Names of people (Past)</a>
								<input type="hidden" value="<?php //htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php //htmlout($username['name']); ?>">
							</li> -->
					<?php endif; ?>

					<!-- Events Admin -->
					<?php if (userHasRole('Events Admin')): ?>
						<li><a href="events/">Manage  All Events </a>(excluding seminars/colloquia</li>	
					<?php endif; ?>

					<?php if (userHasRole('Talks Admin')): ?>
						<li>
							<a href="talks/">Manage  All talks</a>
							(all seminars/colloquia and also triveni, mehta lectures)
						</li>	

					<?php endif; ?>
					
					<!-- Astro Editor -->	
					<?php if (userHasRole('Astro Editor')): ?>	
						<li>
							<a href="events/astro/">Manage Events of Astrophysics Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/physics/">Manage Colloquia (Physics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/astro/">Manage Seminars (Astrophysics)</a>
						</li>
					<?php endif; ?>
							
					<!-- condmat Editor -->
					<?php if (userHasRole('CondMat Editor')): ?> 
						<li>
							<a href="events/condmat/">Manage Events of Condensed Matter Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/physics/">Manage Colloquia (Physics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/condmat/">Manage Seminars (Condensed Matter)</a></li>
					<?php endif; ?>

					<!-- neutrino Editor -->
					<?php if (userHasRole('Neutrino Editor')): ?> 
						<li>
							<a href="events/neutrino/">Manage Events of Neutrino and High Energy Physics 
								Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/physics/">Manage Colloquia (Physics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/neutrino/">Manage Seminars (Neutrino and High Energy Physics)</a>
						</li>
					<?php endif; ?>

					<!-- pheno Editor -->
					<?php if (userHasRole('Pheno Editor')): ?> 
							
						<li>
							<a href="events/pheno/">Manage Events of Phenomenology Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/physics/">Manage Colloquia (Physics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/pheno/">Manage Seminars (Phenomenology)</a>
						</li>
					<?php endif; ?>

					<!-- qic editor -->
					<?php if (userHasRole('QIC Editor')): ?> 
						<li>
							<a href="events/qic/">Manage Events of QIC Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/physics/">Manage Colloquia (Physics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/qic/">Manage Seminars (QIC)</a>
						</li>
					<?php endif; ?>

					<!-- Strings Editor -->
					<?php if (userHasRole('Strings Editor')): ?> 
						<li>
							<a href="events/strings/">Manage Events of Strings Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/physics/">Manage Colloquia (Physics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/strings/">Manage Seminars (String Theory)</a>
						</li>
					<?php endif; ?>

					<!-- Math Editor -->
					<?php if (userHasRole('Math Editor')): ?> 
						<li>
							<a href="events/math/">Manage Events of Mathematics Group</a>
						</li>
						<!--<li>
                                                        <a href="talks/colloquia/mathematics/">Manage Colloquia (Mathematics)</a>
                                                </li>-->
						<li>
							<a href="talks/seminars/math/">Manage Seminars (Mathematics)</a>
						</li>
					<?php endif; ?>

					<!-- Tender admin -->
					<?php if (userHasRole('Tender Admin')): ?>
						<li>
							<a href="tenders/">Upload, Edit, Archive, Delete Tender Documents/Notices</a>
						</li>
					<?php endif; ?>
					
					<!-- Tender uploader -->
					<?php if (userHasRole('Tenders Uploader')): ?>
							<li>
								<a href="#">Upload, Edit Tender Documents</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
					<?php endif; ?>
					
					<!-- Publication viewer -->
					<?php if (userHasRole('Publication viewer')): ?>
							<li>
								<a href="#">View the list of Publications</a>
								<input type="hidden" value="<?php htmlout($username['id']); ?>" />
								<input type="hidden" value="<?php htmlout($username['name']); ?>">
							</li>
					<?php endif; ?>
					</ol>

					<?php endforeach; ?>
							
							<!-- <li><a href="hi/news_hi">Manage Hindi News</a></li> -->
							<!-- <li><a href="hi/people_hi">Manage People in Hindi</a></li> -->
						
				</div><!--End of .main -->
				<?php include 'logout.inc.html.php'; ?>
			</div><!--End of .content, .group -->
			
		</div><!--End of .container -->
		<?php include $path . 'includes/footer-cms.html.php'; ?>
		<!-- 	<div class="foot">
			<footer class="group">
					<div class="update">
						<?php //include.php
	       			$file = __FILE__;
              $lastmod = date("M d, Y @ h:ia", filemtime($file));
              echo "Last updated: " . $lastmod;
	        	?>
					</div>
			<?php //include $path . 'includes/footer.html.php'; ?>
		</div> --><!--End of .foot -->

	</body>
</html>
