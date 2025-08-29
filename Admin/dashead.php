<?php

?>
<body>


<nav>

      <div class="home-content">
        <i class="bx bx-menu"></i>
        <span class="text">Dashboard</span>
      </div>

     
      
	  <div class="profile-details">
		<a href="Adminprofile.php">
        <img src="images/profile.jpg" alt="">
        <span class="admin_name">Profile Details</span>
        <i class='bx bx-chevron-down' ></i>
		</a>
      </div>

      </nav>

      <script> 
    var box  = document.getElementByClassName('icon');
var down = false;


function toggleNotifi(){
	if (down) {
		box.style.height  = '0px';
		box.style.opacity = 0;
		down = false;
	}else {
		box.style.height  = '510px';
		box.style.opacity = 1;
		down = true;
	}
}
    </script>
</body>