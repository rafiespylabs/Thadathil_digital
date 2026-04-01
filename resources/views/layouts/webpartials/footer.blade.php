<footer class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Footer Header Start -->
                <div class="footer-header">
                    <!-- Footer Logo Start -->
                    <div class="footer-logo">
                        <img src="{{asset('web/assets/images/logo/logo.png')}}" alt="Thadathil Digital Footer Logo">
                    </div>
                    <!-- Footer Logo End -->
                    
                    <!-- Footer Social Links Start -->
                    <div class="footer-social-links">
                        @if(Route::currentRouteName() == 'frontend.studio-service-kochi')
                        <ul>
                            <li><a href="https://www.youtube.com/@TD_Studio.official" target="blank"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="https://www.facebook.com/profile.php?id=61583523340566" target="blank" ><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href=" https://www.instagram.com/" target="blank"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                        @else
                        <ul>
                            <!-- <li><a href="https://www.linkedin.com/company/thadathildigitalconnects/" target="blank"><i class="fa-brands fa-linkedin"></i></a></li> -->
                            <li><a href="https://www.facebook.com/share/1Q1jPDkxBQ/" target="blank" ><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/thadathil_digital_conects_" target="blank"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                        @endif
                    </div>
                    <!-- Footer Social Links End -->
                </div>
                <!-- Footer Header End -->
            </div>

            <div class="col-lg-4">
                <!-- Footer Newsletter Form Start -->
                <!-- <div class="footer-links footer-newsletter-form">
                    <h3>Subscribe our newsletter:</h3>
                    <p>Protecting networks, systems data from evolving. </p>
                    <form id="newsletterForm" action="#" method="POST">
                        <div class="form-group">
                            <input type="email" name="email" class="form-control" id="mail" placeholder="Enter Your Email" required="">
                            <button type="submit" class="newsletter-btn"><i class="fa-regular fa-paper-plane"></i></button>
                        </div>
                    </form>
                </div> -->
                <div class="footer-links">
                    <h3>Contact Address</h3>
                    <ul>
                        <li><a href="tel:+123456789">+91  9947699837</a></li>
                        @if(Route::currentRouteName() == 'frontend.studio-service-kochi')
                        <li><a href="mailto:thadathildigitalstudio@gmail.com"> thadathildigitalstudio@gmail.com</a></li>
                        @else
                        <li><a href="mailto:thadathildigitalmarketing@gmail.com"> thadathildigitalmarketing@gmail.com</a></li>
                        @endif
                        <li>1st Floor, Castle of Dreams Building
                            Choondy, Kolenchery
                            Ernakulam – 682308
                        </li>
                    </ul>
                </div>
                <!-- Footer Newsletter Form End -->
            </div>

            <div class="col-lg-2 col-md-3 col-6">
                <!-- Footer Links Start -->
                <div class="footer-links footer-quick-links">
                    <h3>Quick link</h3>
                    <ul>
                        <li><a href="/">home</a></li>
                        <li><a href="/about-us">about us</a></li>
                        <li><a href="/digital-services">services</a></li>
                        <li><a href="/portfolio">Projects</a></li>
                        <li><a href="/blogs">blogs</a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>
            
            <div class="col-lg-3 col-md-3 col-6">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>Services</h3>
                    <ul>
                        @foreach($services as $service)
                        <li><a href="/digital-service-details/{{$service->slug}}">{{$service->caption}}</a></li>
                        @endforeach 
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>
            
            <div class="col-lg-3 col-md-3 col-6">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="/sitemap">Sitemap</a></li>
                        <li><a href="/terms_conditions">Term's & condition </a></li>
                        <li><a href="/privacy-policy">Privacy policy</a></li>
                        <li><a href="/contact-us">Contact us</a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>
            
            <!-- <div class="col-lg-2 col-md-3 col-6">
            </div> -->
        </div>
    </div>
    <!-- Footer Copyright Start -->
    <div class="footer-copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- Footer Copyright Text Start -->
                    <div class="footer-copyright-text">
                        <p>Copyright © 2026 All Rights Reserved.</p>
                    </div>
                    <!-- Footer Copyright Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Footer Copyright End -->
</footer>