<?php 
  $pagetitle = 'Register'; 
  include_once $path . 'includes/head-admin-responsive.html.php'; 
?>
    <div class="container">
         
      <div id="content" class="row row-padding content group">
        <div class="main">
          <h1>Register</h1> 
          <div class="warning-box">
            <p>Username is your HRI email id <span class="strong">excluding</span> the domain name, i.e. [at]hri.res.in</p>
          </div>
          <div class="space15"></div>
          <form action="" method="post" id="register">   
            
            <div class="user">
              <!-- the email input field uses a HTML5 email type check -->
              <span class="user">
                <label for="email">Username: </label>
                <input id="email" class="login_input" type="text" name="email" required />
              </span>
            </div>
            <div class="clear"></div>
            <div class="pass">
              <span class="pass">
                <label for="password_new">Password*: </label>
                <input id="password_new" type="password" name="password_new" pattern=".{6,}" required autocomplete="off" />  
              </span>
            </div>
            <div class="clear"></div>
            <p class="blue-box">(min. 6 characters!)
                <!--Please note: using a long sentence as a password is much much safer than something like "!c00lPa$$w0rd").--> </p>
            <div class="pass">
            <span class="pass">  
              <label for="password_repeat">Repeat password*: </label>
              <input id="password_repeat" type="password" name="password_repeat" pattern=".{6,}" required autocomplete="off" />
              </span>
            </div>
            <div class="clear"></div>  
            <input type="submit" class="inline-button"  name="action" value="Register" />
              
          </form> 

          <div id="ack"></div>
        </div><!--End of .main -->
      </div><!--End of .content, .group -->
      
    </div><!--End of .container -->
   <?php include $path . 'includes/footer-cms.html.php'; ?>
    
    <script type="text/javascript" src="/js/jquery-1.10.0.js"></script>
    <script type="text/javascript" src="/js/register.js"></script>
  </body>
</html>
