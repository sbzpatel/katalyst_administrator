<?php require('header.php'); ?>
    <div class="login">
      <div class="login__check"></div>
      <div class="login__form">
	    <form action="loginprocess.php" method="post">
			<div class="login__row">
			  <svg class="login__icon name svg-icon" viewBox="0 0 10 20">
				<path d="M0,20 a10,8 0 0,1 20,0z M10,0 a4,4 0 0,1 0,8 a4,4 0 0,1 0,-8" />
			  </svg>
			  <input type="text" class="login__input name" placeholder="Username" name="username" required/>
			</div>
			<div class="login__row">
			  <svg class="login__icon pass svg-icon" viewBox="0 0 10 20">
				<path d="M0,20 20,20 20,8 0,8z M10,13 10,16z M4,8 a6,8 0 0,1 12,0" />
			  </svg>
			  <input type="password" class="login__input pass" placeholder="Password" name="pass" required/>
			</div> 
        <button type="submit" class="login__submit"><strong>Sign In</strong></button>
        </form>
		<p class="login__signup">Don't have an account? &nbsp;<a>Sign up</a></p>
	  </div>
    </div>
    
 <?php require('footer.php'); ?> 
