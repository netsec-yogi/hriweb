<?php 
	$pagetitle = 'Log In'; 
	include $path . 'includes/head-admin-responsive.html.php';
?>
		<div class="container">
			<div id="content" class="content row row=padding group">
				<div class="main">
					<h1>Log In </h1>
					<div class="error-box">
						<ul class="travel_desk">
<!--							<li>If you have previleges and this is the first time you 
arrive to this page, please contact Mr. Sanjai Verma to register. </li> --->

							<li><strong>Username is your HRI email Id excluding the domain 
name.</strong></li>
						</ul>
					</div>
			    <?php if (isset($loginError)): ?>
			      <p class="error-box"><?php htmlout($loginError); ?></p>
			    <?php endif; ?>
			    	<div class="sign-in">
		    			<div class="row row-padding group">
				    		<form action="" method="post">
			    				<div class="label">
			    					<label for="email">Username*: </label>
			    					<input type="text" name="email" id="email" required  />
			    				</div>
			    		
					    	  <div class="label">
					    	    <label for="password">Password*: </label>
					    	    <input type="password" name="password" id="password" required />
					    	  </div>

					    	  <div>
					    	   
					    	    <input type="hidden" name="action" value="login" />
					    	    <input type="submit" class="inline-button" value="Log in" />
					    	  </div>
					    	  
				    		</form>
				    	</div> <!--End of .row .row-padding -->
			    	</div>
			    <p><a href="/webadmin/">Return to CMS home</a></p>
				</div><!--End of .main -->
			</div><!--End of .content, .group -->
			
		</div><!--End of .container -->
		<?php include $path . 'includes/footer-cms2.html.php'; ?>


	</body>
</html>
