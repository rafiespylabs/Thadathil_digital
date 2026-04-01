<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="/">
                    <img src="{{asset('web/assets/images/logo/logo.png')}}" alt="Logo">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item">
                                <a class="nav-link" href="/">Home</a>
                            </li>                                
                            <li class="nav-item"><a class="nav-link" href="/about-us">About Us</a>
                             <li class="nav-item submenu"><a class="nav-link" href="/digital-services">Services</a>
                                <ul>     
                                    @foreach($services as $service)
                                    <li class="nav-item"><a class="nav-link" href="/digital-service-details/{{$service->slug}}">{{$service->caption}}</a></li>
                                    @endforeach                                   
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="/portfolio">Projects</a></li>
                            <li class="nav-item"><a class="nav-link" href="/blogs">Blog</a></li>
                            <!-- <li class="nav-item submenu"><a class="nav-link" href="#">Pages</a>
                                <ul>                                        
                                    <li class="nav-item"><a class="nav-link" href="service-single.html">Service Details</a></li>
                                    <li class="nav-item"><a class="nav-link" href="blog-single.html">Blog Details</a></li>
                                    <li class="nav-item"><a class="nav-link" href="projects.html">Projects</a></li>
                                    <li class="nav-item"><a class="nav-link" href="project-single.html">Project Details</a></li>
                                    <li class="nav-item"><a class="nav-link" href="team.html">Our Team</a></li>
                                    <li class="nav-item"><a class="nav-link" href="team-single.html">Team Details</a></li>
                                    <li class="nav-item"><a class="nav-link" href="pricing.html">Pricing</a></li>
                                    <li class="nav-item"><a class="nav-link" href="testimonials.html">Testimonials</a></li>
                                    <li class="nav-item"><a class="nav-link" href="image-gallery.html">Image Gallery</a></li>
                                    <li class="nav-item"><a class="nav-link" href="video-gallery.html">Video Gallery</a></li>
                                    <li class="nav-item"><a class="nav-link" href="faqs.html">FAQs</a></li>
                                    <li class="nav-item"><a class="nav-link" href="404.html">404</a></li>
                                </ul>
                            </li> -->
                            <li class="nav-item"><a class="nav-link" href="/contact-us">Contact Us</a></li>                         
                        </ul>
                    </div>
                    <div class="header-btn">
                        <a href="/contact-us" class="btn-default">Free Consultation</a>
                        <a href="/studio-service-kochi" class="btn-default">Studio</a>
                    </div>
                    <!-- Header Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>