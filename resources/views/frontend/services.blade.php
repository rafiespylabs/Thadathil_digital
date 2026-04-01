<x-frontend-layout>
    <div class="page-header parallaxie" style="background-image: url('{{asset('web/assets/images/bg/services.jpg')}}');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Our services</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">services</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <div class="our-services">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                    <h3 class="wow fadeInUp">our services</h3>
                    <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Smart Digital Strategies That <span>Grow Your Business</span>
                    </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp">
                    <div class="icon-box">
                        <img src="{{ asset($service->icon) }}" alt="">
                    </div>
                    <div class="service-title-box">
                        <div class="service-title">
                        <h3>
                            <a href="{{ route('frontend.service-details', $service->slug) }}">{{$service->caption}}</a>
                        </h3>
                        </div>
                        <div class="service-btn">
                        <a href="{{ route('frontend.service-details', $service->slug) }}">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    <div class="service-content">
                        <p>{{$service->short_description}}</p>
                    </div>
                    </div>
                </div>
                 @endforeach
                <!-- <div class="col-lg-4 col-md-6">
                    <div class="service-item active wow fadeInUp" data-wow-delay="0.2s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/services/ppc_ad.png')}}" alt="">
                    </div>
                    <div class="service-title-box">
                        <div class="service-title">
                        <h3>
                            <a href="service-single.html">Pay-Per-Click (PPC) Advertising</a>
                        </h3>
                        </div>
                        <div class="service-btn">
                        <a href="service-single.html">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    <div class="service-content">
                        <p>Our PPC marketing services include Google PPC, paid Google ads, Meta ads, and full Google Ads campaign management. We run high-performing pay per click advertising campaigns designed for instant visibility, quality leads, and measurable ROI. </p>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/services/content_marketing.png')}}" alt="">
                    </div>
                    <div class="service-title-box">
                        <div class="service-title">
                        <h3>
                            <a href="service-single.html">Content Marketing</a>
                        </h3>
                        </div>
                        <div class="service-btn">
                        <a href="service-single.html">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    <div class="service-content">
                        <p>We are among the growing content creation agencies delivering high-quality digital content creation, including social media content creation, video content creation, and viral contents. From content creation strategy to execution, we help brands understand how to go viral on Instagram and other platforms using creativity, trends, and AI-powered content creation. </p>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/services/content_marketing.png')}}" alt="">
                    </div>
                    <div class="service-title-box">
                        <div class="service-title">
                        <h3>
                            <a href="service-single.html">E commerce management</a>
                        </h3>
                        </div>
                        <div class="service-btn">
                        <a href="service-single.html">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    <div class="service-content">
                        <p>Bulk product listing & updates, SEO-optimized product description, Inventory tracking & automation, Pricing strategies & competitor analysis, Order fulfillment & supply chain optimization, </p>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="0.8s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/services/web-development.png')}}" alt="">
                    </div>
                    <div class="service-title-box">
                        <div class="service-title">
                        <h3>
                            <a href="service-single.html">Web Development & Design</a>
                        </h3>
                        </div>
                        <div class="service-btn">
                        <a href="service-single.html">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    <div class="service-content">
                        <p>As a professional website development company, we offer website creation services, web development services, and conversion-focused design. Our expert website developers build fast, responsive, and user-friendly websites that support your digital marketing and sales goals. </p>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-item wow fadeInUp" data-wow-delay="1s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/services/social_media.png')}}" alt="">
                    </div>
                    <div class="service-title-box">
                        <div class="service-title">
                        <h3>
                            <a href="service-single.html">Social Media Marketing (SMM)</a>
                        </h3>
                        </div>
                        <div class="service-btn">
                        <a href="service-single.html">
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        </div>
                    </div>
                    <div class="service-content">
                        <p>We are a performance-focused social media marketing agency offering social media management, social media advertising, and strategic content planning. From Instagram to Facebook, our SMM and SMMA solutions build engagement, brand trust, and consistent reach using a strong social media strategy and smart scheduling tools. </p>
                    </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <div class="why-choose-us">
        <div class="container">
            <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="why-choose-image">
                <figure class="image-anime reveal">
                    <img src="{{asset('web/assets/images/why-choose-image.jpg')}}" alt="">
                </figure>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="why-choose-content">
                <div class="section-title dark-section">
                    <h3 class="wow fadeInUp">why choose us</h3>
                    <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Because Your Brand Deserves to Be Seen and Remembered</h2>
                </div>
                <div class="why-choose-list">
                    <div class="why-choose-item wow fadeInUp" data-wow-delay="0.4s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/about/mission.png')}}" alt="">
                    </div>
                    <div class="why-choose-item-content">
                        <h3>Strategy First, Always</h3>
                        <p>Clear goals and smart planning guide every campaign.</p>
                    </div>
                    </div>
                    <div class="why-choose-item wow fadeInUp" data-wow-delay="0.6s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/icon-why-choose-3.svg')}}" alt="">
                    </div>
                    <div class="why-choose-item-content">
                        <h3> Data-Backed Decisions</h3>
                        <p>Insights-driven execution ensures measurable results.</p>
                    </div>
                    </div>
                    <div class="why-choose-item wow fadeInUp" data-wow-delay="0.8s">
                    <div class="icon-box">
                        <img src="{{asset('web/assets/images/about/vision.png')}}" alt="">
                    </div>
                    <div class="why-choose-item-content">
                        <h3>Growth-Focused Partnership</h3>
                        <p>We work as your long-term digital growth partner, not just a service provider</p>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="why-choose-counter-list">
                <div class="why-choose-counter-item">
                    <div class="icon-box">
                    <img src="{{asset('web/assets/images/icon-why-choose-counter-1.svg')}}" alt="">
                    </div>
                    <div class="why-choose-counter-content">
                    <h3>
                        <span class="counter">5</span>Star
                    </h3>
                    <p>Best Rated Service</p>
                    </div>
                </div>
                <div class="why-choose-counter-item">
                    <div class="icon-box">
                    <img src="{{asset('web/assets/images/icon-why-choose-counter-2.svg')}}" alt="">
                    </div>
                    <div class="why-choose-counter-content">
                    <h3>
                        <span class="counter">100</span>%
                    </h3>
                    <p> Customer Centric</p>
                    </div>
                </div>
                <div class="why-choose-counter-item">
                    <div class="icon-box">
                    <img src="{{asset('web/assets/images/icon-why-choose-counter-3.svg')}}" alt="">
                    </div>
                    <div class="why-choose-counter-content">
                    <h3>
                        <span class="counter">2 </span>X
                    </h3>
                    <p>ROI Focused</p>
                    </div>
                </div>
                <div class="why-choose-counter-item">
                    <div class="icon-box">
                    <img src="{{asset('web/assets/images/icon-why-choose-counter-4.svg')}}" alt="">
                    </div>
                    <div class="why-choose-counter-content">
                    <h3>
                        <span class="counter">100</span>K
                    </h3>
                    <p>Audience Reached</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    </div>
    <div class="our-testimonials">
        <div class="container">
            <div class="row">
            <div class="col-lg-6">
                <div class="section-title">
                <h3 class="wow fadeInUp">testimonials</h3>
                <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Our clients <span>are saying</span>
                </h2>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="testimonial-box parallaxie">
                <div class="testimonial-video-button">
                    <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">
                    <i class="fa-solid fa-play"></i>
                    </a>
                    <h3>Watch video</h3>
                </div>
                <div class="testimonial-slider-box">
                    <div class="testimonial-slider">
                    <div class="swiper">
                        <div class="swiper-wrapper" data-cursor-text="Drag">
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                            <div class="testimonial-header">
                                <div class="testimonial-company-logo"></div>
                                <div class="testimonial-quote">
                                <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <p>"Highly professional and data-driven! The team at thadathildigitalconnects understands digital marketing inside out. Their customized approach helped us achieve significant growth in brand visibility and customer engagement."</p>
                            </div>
                            <div class="testimonial-body">
                                <div class="author-image">
                                <figure class="image-anime">
                                    <img src="{{asset('web/assets/images/author-1.jpg')}}" alt="">
                                </figure>
                                </div>
                                <div class="author-content">
                                <h3>ILLI</h3>
                                <p>Manager</p>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                            <div class="testimonial-header">
                                <div class="testimonial-company-logo"></div>
                                <div class="testimonial-quote">
                                <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <p>"Exceptional service and great results! thadathildigitalconnects.com helped us improve our website traffic and conversion rates through their targeted marketing strategies. Their expertise and commitment truly set them apart."</p>
                            </div>
                            <div class="testimonial-body">
                                <div class="author-image">
                                <figure class="image-anime">
                                    <img src="{{asset('web/assets/images/author-2.jpg')}}" alt="">
                                </figure>
                                </div>
                                <div class="author-content">
                                <h3>Ayuryoga kuwait</h3>
                                <p>Manager, Kuwait</p>
                                </div>
                            </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="testimonial-item">
                            <div class="testimonial-header">
                                <div class="testimonial-company-logo"></div>
                                <div class="testimonial-quote">
                                <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                </div>
                            </div>
                            <div class="testimonial-content">
                                <p>"The team at thadathildigitalconnects has been instrumental in growing our online presence. Their strategic approach to SEO, social media, and PPC campaigns delivered measurable results."</p>
                            </div>
                            <div class="testimonial-body">
                                <div class="author-image">
                                <figure class="image-anime">
                                    <img src="{{asset('web/assets/images/author-2.jpg')}}" alt="">
                                </figure>
                                </div>
                                <div class="author-content">
                                <h3>Biju Thadathil</h3>
                                <p>Manager,Pindimana</p>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                        <div class="testimonial-btn">
                        <div class="testimonial-button-prev"></div>
                        <div class="testimonial-button-next"></div>
                        </div>
                    </div>
                    </div>
                    <div class="testimonial-contact-info">
                    <div class="testimonial-contact-box">
                        <div class="icon-box">
                        <img src="{{asset('web/assets/images/icon-phone.svg')}}" alt="">
                        </div>
                        <div class="testimonial-contact-content">
                        <p>If you any questions or need help contact with team. <span>
                            <a href="tel:+919947699837">+919947699837</a>
                            </span>
                        </p>
                        </div>
                    </div>
                    <div class="testimonial-contact-btn">
                        <a href="/contact" class="btn-default">contact us</a>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</x-frontend-layout>
