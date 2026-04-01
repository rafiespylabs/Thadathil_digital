<x-frontend-layout>
    @push('styles')
    <style>
        .service-entry-list-content {
            width:unset !important;
        }
    </style>
    @endpush
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">{{$service->caption}}</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('frontend.services') }}">services</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{$service->caption}}</li>
                            </ol>
                        </nav>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="page-single-sidebar">
                        <div class="page-catagery-list wow fadeInUp">
                            <h3>services category</h3>
                            <ul>
                                @foreach($services as $serv)
                                <li><a href="{{route('frontend.service-details', $serv->slug)}}">{{$serv->caption}}</a></li>
                                @endforeach
                                <!-- <li><a href="#">adolescent counseling</a></li>
                                <li><a href="#">depression counseling</a></li>
                                <li><a href="#">stress counseling</a></li>
                                <li><a href="#">meditation counseling</a></li> -->
                            </ul>
                        </div>
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">
                            <div class="sidebar-cta-logo">
                                <img src="images/footer-logo.svg" alt="">
                            </div>
                            <div class="sidebar-cta-content">
                                <p>Ready to Take Your Business to the Next Level?</p>
                            </div>
                            <div class="sidebar-cta-contact">
                                <div class="icon-box">
                                    <img src="images/icon-phone.svg" alt="">
                                </div>
                                <div class="sidebar-cta-contact-content">
                                    <h3><a href="tel:+919947699837"> +91 99476 99837</a></h3>
                                    <p>Get free consultancy</p>
                                </div>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px; margin-top: 20px;" class="sidebar-cta-contact">
                                <i class="fa fa-envelope"></i>
                                <a style="color:white; text-decoration:none;" href="mailto:thadathildigitalmarketing@gmail.com">
                                    thadathildigitalmarketing@gmail.com
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="service-single-content">
                    @if($service->images->count() > 0)
                    <div class="page-single-slider">
                        <div class="swiper">
                        <div class="swiper-wrapper">
                            @foreach($service->images as $image)
                            <div class="swiper-slide">
                            <figure class="image-anime" data-cursor-text="Drag">
                                <img src="{{ asset($image->image_path) }}" alt="{{ $service->caption }}">
                            </figure>
                            </div>
                            @endforeach
                        </div>
                        <div class="page-single-pagination"></div>
                        </div>
                    </div>
                    @endif
                    <div class="service-entry">
                        <p class="wow fadeInUp">{!!$service->content!!}</p>
                        <!-- <div class="service-why-choose-box">
                            <h2 class="wow fadeInUp wow fadeInUp" data-wow-delay="0.4s">Why choose endpoint security</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.6s">Endpoint Security Solutions are essential for protecting your business from ever-evolving cyber threats. By securing every device connected to your network, we provide a robust defense against malware, ransomware, and unauthorized access.</p>
                            <div class="our-benefit-body service-why-choose-list">
                                <div class="benefit-body-item wow fadeInUp">
                                <div class="icon-box">
                                    <img src="{{asset('images/icon-service-why-choose-1.svg')}}" alt="">
                                </div>
                                <div class="benefit-body-item-content">
                                    <h3>comprehensive protection for all connected devices</h3>
                                </div>
                                </div>
                                <div class="benefit-body-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon-box">
                                    <img src="{{asset('images/icon-service-why-choose-2.svg')}}" alt="">
                                </div>
                                <div class="benefit-body-item-content">
                                    <h3>24/7 support & continuous security updates</h3>
                                </div>
                                </div>
                                <div class="benefit-body-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon-box">
                                    <img src="{{asset('web/assets/images/icon-service-why-choose-3.svg')}}" alt="">
                                </div>
                                <div class="benefit-body-item-content">
                                    <h3>seamless integration existing it infrastructure</h3>
                                </div>
                                </div>
                                <div class="benefit-body-item wow fadeInUp" data-wow-delay="0.6s">
                                <div class="icon-box">
                                    <img src="{{asset('web/assets/images/icon-service-why-choose-4.svg')}}" alt="">
                                </div>
                                <div class="benefit-body-item-content">
                                    <h3>scalable solutions tailored to your business needs</h3>
                                </div>
                                </div>
                            </div>
                            <p class="wow fadeInUp" data-wow-delay="0.8s">It provides comprehensive protection against malware, ransomware, and other threats, with real-time monitoring and proactive defense to safeguard all your connected devices and ensure business continuity.</p>
                        </div>  -->
                        <!-- <div class="service-entry-feature-box">
                            <h2 class="wow fadeInUp">Feature of endpoint security</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Provides advanced threat detection, real-time monitoring, proactive defense, and seamless integration for comprehensive protection of all connected devices, ensuring quick response to threats.</p>
                            <div class="service-feature-list">
                                <div class="service-feature-item wow fadeInUp">
                                    <div class="service-feature-box">
                                        <div class="icon-box">
                                            <img src="{{asset('web/assets/images/icon-service-1.svg')}}" alt="">
                                            </div>
                                            <div class="service-feature-title">
                                            <h3>advanced threat detection</h3>
                                            </div>
                                        </div>
                                        <div class="service-feature-content">
                                            <p>Protects all connected devices across your network.</p>
                                        </div>
                                    </div>
                                    <div class="service-feature-item wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="service-feature-box">
                                            <div class="icon-box">
                                            <img src="{{asset('web/assets/images/icon-service-6.svg')}}" alt="">
                                            </div>
                                            <div class="service-feature-title">
                                            <h3>real-time monitoring</h3>
                                            </div>
                                        </div>
                                        <div class="service-feature-content">
                                            <p>Protects all connected devices across your network.</p>
                                        </div>
                                    </div>
                                    <div class="service-feature-item wow fadeInUp" data-wow-delay="0.4s">
                                        <div class="service-feature-box">
                                            <div class="icon-box">
                                            <img src="{{asset('web/assets/images/icon-service-3.svg')}}" alt="">
                                            </div>
                                            <div class="service-feature-title">
                                            <h3>user-friendly interface</h3>
                                            </div>
                                        </div>
                                        <div class="service-feature-content">
                                            <p>Protects all connected devices across your network.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="service-entry-image-list">
                                    <div class="service-entry-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{asset('web/assets/images/service-entry-image.jpg')}}" alt="">
                                    </figure>
                                    </div>
                                    <div class="service-entry-list-content wow fadeInUp" data-wow-delay="0.6s">
                                    <p>Provides advanced threat detection, monitoring & proactive defense to secure all devices & prevent malware and ransomware attacks.</p>
                                    <ul>
                                        <li>comprehensive device coverage</li>
                                        <li>automated threat response</li>
                                        <li>regular security updates</li>
                                        <li>scalable and flexible</li>
                                    </ul>
                                    </div>
                                </div>
                            </div> 
                        </div> -->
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
                                            <a href="/contact-us" class="btn-default">contact us</a>
                                        </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                        <div class="team-single-content">
                            <div class="team-single-form">
                                <div class="section-title wow fadeInUp" data-wow-delay="0.6s">
                                <h2>Get in touch with us</h2>
                                </div>
                                <div class="member-contact-form">
                                <form id="contactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.8s">
                                    <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="fname" class="form-control" id="fname" placeholder="First name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="lname" class="form-control" id="lname" placeholder="Last name" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="form-group col-md-12 mb-4">
                                        <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Your Phone No." required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="form-group col-md-12 mb-4">
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter Your E-mail" required>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="form-group col-md-12 mb-5">
                                        <textarea name="message" class="form-control" id="message" rows="4" placeholder="Write Message"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default">
                                        <span>submit message</span>
                                        </button>
                                        <div id="msgSubmit" class="h3 hidden"></div>
                                    </div>
                                    </div>
                                </form>
                                </div>
                            </div>
                        </div>
                    <!-- <div class="page-single-faqs">
                        <div class="section-title">
                        <h2 class="wow fadeInUp" data-cursor="-opaque">Frequently <span>asked questions</span>
                        </h2>
                        <p>We Are Here to Clear Your Doubts</p>
                        </div>
                        <div class="faq-accordion" id="faqaccordion">
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1"> How do SEO, social media, and content creation help my business grow? </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#faqaccordion">
                            <div class="accordion-body">
                                <p>SEO improves your website ranking, social media builds brand engagement, and content
                                    creation drives visibility, trust, and organic traffic across digital platforms.
                                </p>
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button " type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">. What results can I expect from PPC, Google Ads, and Meta Ads?</button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="heading2" data-bs-parent="#faqaccordion">
                            <div class="accordion-body">
                                <p>Pay-per-click advertising, including Google Ads and Meta Ads, delivers instant visibility,
                                    targeted traffic, and faster lead generation with measurable ROI.</p>
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Do you provide website development and graphic designing services?</button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqaccordion">
                            <div class="accordion-body">
                                <p>Yes, we offer website development, website design, and professional graphic designing to
                                    create fast, user-friendly, and visually strong digital experiences.
                                </p>
                            </div>
                            </div>
                        </div>
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                            <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">What studio services does Thadathil Digital Connects offer?</button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#faqaccordion">
                            <div class="accordion-body">
                                <p>Our creative studio in Kochi provides photo shoots, video production, live streaming, podcast
                                    recording, wedding shoots, and family photoshoots for high-quality digital content.
                                </p>
                            </div>
                            </div>
                        </div>
                        </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>