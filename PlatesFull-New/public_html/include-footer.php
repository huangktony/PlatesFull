    <footer class="footer">
        <style>

@media (max-width: 575px) {
    footer .footer-links ul {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 8px 20px !important;
    }

    footer .footer-links ul li {
        display: block !important;
        width: 100% !important;
    }
}
</style>

        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <div class="footer-content">
                        <div class="footer-text">
                            <img src="<?php echo LOGO; ?>" alt="<?php echo TITLE; ?>">
                            <p>Connecting chefs & home cooks to consumers.</p>
                        </div>
                        <div class="footer-icons">
                            <p>For more, follow us on</p> 
                            <ul>
                                <li><a href="https://www.facebook.com/profile.php?id=61561139441687" rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="https://www.instagram.com/the.platesfull/" rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="https://www.linkedin.com/company/platesfull/" rel="nofollow noopener noreferrer" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <div class="footer-content">
                        <div class="footer-links">
                            <h4>Useful Links</h4>
                            <ul>
                                <li><a href="<?php echo $pgl_user_login; ?>"><i class="fas fa-caret-right"></i>Login</a></li>
                                <li><a href="<?php echo $pgl_user_signup; ?>"><i class="fas fa-caret-right"></i>Register</a></li>
                                <li><a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" rel="nofollow noopener noreferrer" target="_blank"><i class="fas fa-caret-right"></i>Gift Card</a></li>
                                <li><a href="<?php echo $pgl_privacy; ?>"><i class="fas fa-caret-right"></i>Privacy policy</a></li>
                                <li><a href="<?php echo $pgl_terms; ?>"><i class="fas fa-caret-right"></i>Terms of use</a></li>
                                <li><a href="<?php echo $pgl_faq; ?>"><i class="fas fa-caret-right"></i>FAQs</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <div class="footer-content">
                        <div class="footer-links">
                            <h4>About Us</h4>
                            <ul>
                                <li><a href="<?php echo $pgl_our_story; ?>"><i class="fas fa-caret-right"></i>Our story</a></li>
                                <li><a href="<?php echo $pgl_our_chefs; ?>"><i class="fas fa-caret-right"></i>Our chefs</a></li>
                                <li><a href="<?php echo $pgl_party_helper; ?>"><i class="fas fa-caret-right"></i>Our Party Helpers</a></li>
                                <li><a href="<?php echo $pgl_chef_signup; ?>"  <?php if(isset($_SESSION['pf-customerDetails'])) { echo 'target="_blank"'; } ?>><i class="fas fa-caret-right"></i>Join our team</a></li>
                                <li><a href="<?php echo $pgl_blog_listing; ?>"><i class="fas fa-caret-right"></i>Our blog</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-4">
                    <div class="footer-content">
                        <div class="footer-links">
                            <h4>Top Cities Supported</h4>
                           
                            <ul>
                                 <?php
                                $smDBNameCity    = 'sm_city'; $smFieldPrefix = 'city';
                                $fieldID     = $smFieldPrefix.'ID';
                                $fieldName   = $smFieldPrefix.'Name';
                                $fieldFlag   = $smFieldPrefix.'Flag'; 
                                $fieldStatus = $smFieldPrefix.'Status';
                                $a = 1;
                                $erpsmSqlEachTable = $mysqli->query("SELECT * FROM $smDBNameCity WHERE $fieldFlag=1 AND $fieldStatus=1 AND cityForFooter=1 order by cityName");
                                while($erpsmEachTableRow = mysqli_fetch_array($erpsmSqlEachTable)) {
                                        $smFieldName = $erpsmEachTableRow[$fieldName];
                                        $smFieldID = $erpsmEachTableRow[$fieldID];

                                        $slug         = strtolower($smFieldName);
                                        $slug         = preg_replace('/\s+/', '-', $slug);
                                        $slug         = preg_replace('/[^a-z0-9-]/', '', $slug);
                                        $cityseoClean = trim($slug, '-');
                                 ?>  
                                <li style="color: white;">

                                    <!-- <a onclick="javascript:submitCity(<?php echo $smFieldID; ?>)"><i class="fas fa-map-marker-alt"></i> <?php echo $smFieldName; ?></a> -->

                                <!-- <form method="post" action="<?php echo $pgl_our_chefs; ?>" id="cityForm<?php echo $smFieldID; ?>" style="display:inline;">
                                    <input type="hidden" name="chefCity" value="<?php echo $smFieldID; ?>" />
                                    <button type="submit" name="formsearchSubmit" style="display:none;"></button>
                                    <a href="javascript:void(0);" onclick="document.getElementById('cityForm<?php echo $smFieldID; ?>').querySelector('button').click();" style="color: var(--col-text-light);">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo $smFieldName; ?>
                                    </a>
                                </form> -->

                                <a href="<?php echo $domainName; ?>/personal-chef/<?php echo $cityseoClean ?>" style="color: var(--col-text-light);">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo $smFieldName; ?>
                                    </a>


                                </li>
                                <!-- <li><a href="javascrip:void(0)"><i class="fas fa-map-marker-alt"></i> Dallas</a></li> -->
                                <?php } ?>
                            </ul>
                      
                            
                            <h4 class="mt-5">Get In Touch</h4>
                            <ul>
                                <!--<li><a href="javascrip:void(0)"><i class="fas fa-map-marker-alt"></i>Leander, Texas, US</a></li>-->
                                <li><a href="sms: +1-512-256-0732"><i class="fas fa-message"></i> +1-512-256-0732</a></li>
                                <li><a href="mailto:info@platesfull.com"><i class="fas fa-envelope"></i>info@platesfull.com</a></li>
                            </ul>
                          </div>
                        
                        <!--<div class="footer-img">-->
                        <!--    <a href="javascrip:void(0)"><img src="<?php echo $domainName; ?>/assets/svg/google-play.svg"></a>-->
                        <!--    <a href="javascrip:void(0)"><img src="<?php echo $domainName; ?>/assets/svg/apple-store.svg"></a>-->
                        <!--</div>-->
                        
                           </div>
                        </div>
                </div>
            </div>
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-xl-12">
                    <div class="footer-content">
                        <div class="footer-bg">
                            <img src="<?php echo $domainName; ?>/assets/svg/footer-bg.svg" alt="Platesfull">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="footer-bottom">
                        <p class="m-0">© <?php echo date('Y'); ?> Platesfull.com. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
        

    </footer>