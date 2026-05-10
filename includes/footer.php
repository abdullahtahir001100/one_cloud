<footer>
    <div class="contain">
        <div class="main_row flex">
            <div class="col">
                <div class="in_col">
                    <h4>Contact Us</h4>
                    <ul class="list info_list">
                        <li>
                            <img src="<?= $baseurl ?>assets/images/phone.svg" alt="Failed to load icon">
                            <a href="tel: 347-919-5222"> 347-919-5222</a>
                        </li>
                        <li>
                            <img src="<?= $baseurl ?>assets/images/mail.svg" alt="Failed to load icon">
                            <a href="mailto:Contact@onecloud.com">Contact@onecloud.com</a>
                        </li>
                    </ul>
                    <!-- <div class="social_logon">
                        <a target="_blank" rel="noreferrer" href="https://www.facebook.com/">
                            <img src="/images/facebook.svg" alt="">
                        </a>
                        <a target="_blank" rel="noreferrer" href="https://twitter.com/">
                            <img src="/images/twitter.svg" alt="">
                        </a>
                        <a target="_blank" rel="noreferrer" href="https://web.whatsapp.com/">
                            <img src="/images/whatsapp.svg" alt="">
                        </a>
                        <a target="_blank" rel="noreferrer" href="https://instagram.com/">
                            <img src="/images/instagram.svg" alt="">
                        </a>
                        <a target="_blank" rel="noreferrer" href="https://www.linkedin.com">
                            <img src="/images/linkedin.svg" alt="">
                        </a>
                    </div> -->
                </div>
            </div>
            <div class="col">
                <h4>Short Links</h4>
                <div class="in_col mid_col">
                    <ul class="list">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="solutions.php">Solutions and services</a></li>
                        <li><a href="partners.php">Partners</a></li>
                        <li><a href="content_hub.php">Content Hub</a></li>
                    </ul>
                    <ul class="list">
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="case_studies.php">Case Studies</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="terms_conditions.php">Terms and conditions</a></li>
                    </ul>
                </div>
            </div>
            <div class="col">
                <div class="in_col subscribe">
                    <h4>Join Our Mailing List</h4>
                    <span>Stay up to date with the latest news and deals!</span>
                    <form method="POST">
                        <input type="text" placeholder="@ email address" name="email" id="frm-email" class="input" required="" value="">
                        <button type="submit" class="site_btn orange">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        <p class="text-center">© 2023 By <a href="">OneCloud</a> All Rights Reserved</p>
    </div>
</footer>

<!-- Main Js -->
<?php require_once('includes/commonjs.php'); ?>