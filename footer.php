<?php


?>




<div class="footer-details">
                <div class="bpms-details">
                    <h3>bpms</h3>
                    <?php
                    $query=mysqli_query($connect,"select * from pages where PageType='aboutUS' ");
                    $cnt=1;
                    while ($row=mysqli_fetch_array($query)) {

                    ?>
                   <p> <?php  echo substr($row['pageDescription'],0,200);?><a href="about.php">"  "</a></p>
                   <?php } ?>
                    
                   
                    
                </div>

                <div class="links">
                    <h3>links</h3>
                    <ul>
                        <li><a href="./index.php" class="footer-links">home</a></li>
                        <li><a href="./about.php" class="footer-links">about</a></li>
                        <li><a href="./services.php" class="footer-links">services</a></li>
                        <li><a href="./Admin/login.php" class="footer-links">admin</a></li>
                        <li><a href="./contact.php" class="footer-links">contact</a></li>
                    </ul>
                </div>

                <div class="footer-contact">
                    <h3>Have a Question?</h3>

                    <?php
                    $query=mysqli_query($connect,"select * from pages where PageType='ContactUs' ");
                    $cnt=1;
                    while ($row=mysqli_fetch_array($query)) {

                    ?>
                   
                    <ul>
                        <li class="f-address"><i class="fa-solid fa-location-dot" ></i><p><?php  echo $row['parlorAddress'];?></p></span></li>
                        <li class="f-phone"><i class="fa-solid fa-phone"></i><p><?php  echo $row['mobileNumber'];?></p></li>
                        <li class="f-mail"><i class="fa-solid fa-envelope"></i><p><?php  echo $row['Email'];?></p></li>
                    </ul>
                </div>
                <?php }?>

            </div>
            <p class="foot-note">2025 © Beauty Parlour Management System</p>