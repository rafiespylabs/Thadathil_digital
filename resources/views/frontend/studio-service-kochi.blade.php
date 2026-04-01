<x-frontend-layout>
    @push('styles')
    <style>
        #enquiryModal #modalBody ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        #enquiryModal #modalBody ul li {
            background: #ffffff;
            padding: 14px 18px 14px 45px;
            margin-bottom: 12px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;              /* Makes text bold */
            color: #222;                   /* Darker text */
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            position: relative;
            transition: all 0.3s ease;
        }

        #enquiryModal #modalBody ul li::before {
            content: "✔";
            position: absolute;
            left: 15px;
            top: 13px;
            font-size: 16px;
            font-weight: bold;
            color: #1cc88a;
        }

        #enquiryModal #modalBody ul li:hover {
            transform: translateX(6px);
            background: #f8f9fc;
        }
        .page-blog{
            padding : 30px !important;
        }
    </style>
    @endpush
    <div class="what-we-do">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="what-we-do-image">
                    <div class="what-we-do-img-1">
                        <figure class="image-anime reveal">
                        <img src="{{asset('web/assets/images/what-we-do-img-1.jpg')}}" alt="">
                        </figure>
                    </div>
                    <div class="what-we-do-img-2">
                        <figure class="image-anime reveal">
                        <img src="{{asset('web/assets/images/what-we-do-img-2.jpg')}}" alt="">
                        </figure>
                    </div>
                    <!-- <div class="company-experience-box what-we-do-circle">
                        <h2>
                        <span class="counter">25</span>+
                        </h2>
                        <p>Years of experience </p>
                    </div> -->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="what-we-do-content">
                        <div class="section-title">
                            <!-- <h3 class="wow fadeInUp">Who We Are</h3> -->
                            <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">PRODUCTION HOUSE & <span>CREATIVE STUDIO</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.4s">We are a full-service <b>production house and creative studio in Kochi,</b> built to transform ideas
                            into powerful visual stories. From professional photography and video production to podcast
                            recording and live streaming services, our digital studio is designed to support brands, creators,
                            and families with high-quality, end-to-end production solutions.</p>
                            <p>Whether it’s a commercial shoot, a personal milestone, or a live broadcast, our studio combines
                            creativity, technology, and experience to deliver visuals that feel real, engaging, and impactful.</p>
                        </div>
                        <!-- <div class="what-we-do-body wow fadeInUp" data-wow-delay="0.6s">
                            <ul>
                            <li>Proactive Threat Detection and Incident Response</li>
                            <li>Advanced Network Security and Intrusion Prevention</li>
                            <li>Data Encryption and Secure Information Management</li>
                            </ul>
                        </div>
                        <div class="what-we-list wow fadeInUp" data-wow-delay="0.8s">
                            <div class="what-we-item">
                            <div class="icon-box">
                                <img src="images/icon-what-we-item-1.svg" alt="">
                            </div>
                            <div class="what-we-item-content">
                                <h3>network and firewall security</h3>
                            </div>
                            </div>
                            <div class="what-we-item">
                            <div class="icon-box">
                                <img src="images/icon-what-we-item-2.svg" alt="">
                            </div>
                            <div class="what-we-item-content">
                                <h3>data protection and encryption</h3>
                            </div>
                            </div>
                        </div> -->
                    </div>
                </div> 
            </div>
            <div class="row align-items-center mt-5">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2 class="wow fadeInUp text-center" data-wow-delay="0.2s" data-cursor="-opaque">Production House – <span>Create. Capture. Connect.</span></h2>
                    </div>
                    <p>A great visual does more than look good—it communicates emotion, builds trust, and leaves a
                    lasting impression. Our <b>production company</b> brings together skilled professionals, advanced
                    equipment, and a purpose-built <b>digital studio</b> to produce content that connects with audiences
                    across platforms.
                    </p>
                    <p>From <b>creative photoshoots</b> and cinematic videos to live streaming and podcast production, we
                    help brands stand out, creators be heard, and families preserve moments that matter. With
                    complete control over lighting, sound, and post-production, every project is handled with
                    precision and care—because every frame tells a story.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="page-blog">
        <div class="container">
            <div class="section-title text-center">
                <h3 class="wow fadeInUp">Services</h3>
                <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">OUR STUDIO &  <span>PRODUCTION SERVICES</span></h2>
            </div>
            <div class="row">
                @foreach($studio_services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp">
                        <div class="post-featured-image">
                            <a href="#" data-cursor-text="View" class="loadContent" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                <figure class="image-anime">
                                    <img src="{{asset('images/studio_services/' . $service->image)}}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="post-item-content">
                            <div class="post-item-body">
                                <h2>
                                    <a href="#">{{ $service->title }}</a>
                                </h2>
                                <div class="hiddenData" style="display:none;">
                                    <p>{{ $service->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <!-- <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="post-featured-image">
                            <a href="#" data-cursor-text="View" class="loadContent" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            <figure class="image-anime">
                                <img src="{{asset('web/assets/images/studio-service/products_shoot.jpeg')}}" alt="">
                            </figure>
                            </a>
                        </div>
                        <div class="post-item-content">
                            <div class="post-item-body">
                                <h2>
                                    <a href="#">Product & E-Commerce Shoots</a>
                                </h2>
                                <div class="hiddenData" style="display:none;">
                                    <p>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="post-featured-image">
                            <a href="#" data-cursor-text="View" class="loadContent" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            <figure class="image-anime">
                                <img src="{{asset('web/assets/images/studio-service/videio_production.jpeg')}}" alt="">
                            </figure>
                            </a>
                        </div>
                        <div class="post-item-content">
                            <div class="post-item-body">
                                <h2>
                                    <a href="#">Video Production & Editing</a>
                                </h2>
                                <div class="hiddenData" style="display:none;">
                                    <p>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            <!-- <div class="row mt-4">
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="0.6s">
                        <div class="post-featured-image">
                            <a href="#" data-cursor-text="View" class="loadContent" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            <figure class="image-anime">
                                <img src="{{asset('web/assets/images/studio-service/live_stream.jpeg')}}" alt="">
                            </figure>
                            </a>
                        </div>
                        <div class="post-item-content">
                            <div class="post-item-body">
                                <h2>
                                    <a href="#">Live Streaming & Performance</a>
                                </h2>
                                <div class="hiddenData" style="display:none;">
                                    <p>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="0.8s">
                    <div class="post-featured-image">
                        <a href="#" class="loadContent" data-cursor-text="View" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            <figure class="image-anime">
                                <img src="{{asset('web/assets/images/studio-service/creative shoot.jpeg')}}" alt="">
                            </figure>
                        </a>
                    </div>
                    <div class="post-item-content">
                        <div class="post-item-body">
                            <h2>
                                <a href="#">Creative Photoshoots</a>
                            </h2>
                            <div class="hiddenData" style="display:none;">
                                <p>
                                </p>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="1s">
                    <div class="post-featured-image">
                        <a href="#" class="loadContent" data-cursor-text="View" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                        <figure class="image-anime">
                            <img src="{{asset('web/assets/images/studio-service/outdoor_photography.jpeg')}}" alt="">
                        </figure>
                        </a>
                    </div>
                    <div class="post-item-content">
                        <div class="post-item-body">
                            <h2>
                                <a href="#">Location / Outdoor Shoots</a>
                            </h2>
                            <div class="hiddenData" style="display:none;">
                                <p>
                                </p>
                            </div>                        
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="1s">
                    <div class="post-featured-image">
                        <a href="#" class="loadContent" data-cursor-text="View" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                        <figure class="image-anime">
                            <img src="{{asset('web/assets/images/studio-service/passport&vissa.jpeg')}}" alt="">
                        </figure>
                        </a>
                    </div>
                    <div class="post-item-content">
                        <div class="post-item-body">
                            <h2>
                                <a href="#">Passport & Visa Photos</a>
                            </h2>
                            <div class="hiddenData" style="display:none;">
                                <p>
                                </p>
                            </div>  
                        </div>
                    </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="post-item wow fadeInUp" data-wow-delay="1s">
                        <div class="post-featured-image">
                            <a href="#" class="loadContent" data-cursor-text="View" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                            <figure class="image-anime">
                                <img src="{{asset('web/assets/images/studio-service/family&portrait.jpeg')}}" alt="">
                            </figure>
                            </a>
                        </div>
                        <div class="post-item-content">
                            <div class="post-item-body">
                                <h2>
                                    <a href="#">Family & Portrait Photography</a>
                                </h2>
                                <div class="hiddenData" style="display:none;">
                                    <p>
                                    </p>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
    <div class="what-we-do">
        <div class="container">
            <div class="row align-items-center mt-5">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2 class="wow fadeInUp text-center" data-wow-delay="0.2s" data-cursor="-opaque">Studio in Kochi –<span>Designed for Creativity</span></h2>
                    </div>
                    <p>Our modern studio in Kochi is thoughtfully designed for shoots, recordings, and studio rent,
                        offering a professional yet comfortable space for creators, brands, and families. Built as a
                        flexible photo frame studio and digital studio, it supports photography, video production,
                        podcast recording, and live streaming services—all under one roof.
                    </p>
                    <p>With controlled lighting, high-quality equipment, and adaptable setups, the studio allows creative
                    freedom without technical limitations. Whether you’re planning a product shoot, a creative
                    photoshoot, a family portrait session, or a full-scale video production, our space is designed to
                    make the process smooth, efficient, and stress-free—so you can focus on creativity while we
                    handle the details.
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="our-faqs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="faq-content">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">faq</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Questions <span>answered clearly</span>
                        </h2>
                    </div>
                    <div class="faq-image">
                        <figure class="image-anime reveal">
                        <img src="{{ asset('web/assets/images/faq-image.jpg') }}" alt="">
                        </figure>
                    </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="faq-accordion" id="accordion">
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    What services does your production house offer?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Our production house offers end-to-end creative services including photography, video
                                    production and editing, podcast recording, live streaming services, product and
                                    e-commerce shoots, wedding and family photography, baby and newborn photoshoots,
                                    passport and visa photos, and outdoor location shoots. We also provide studio rent for
                                    creators and brands looking for a professional setup in Kochi.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                   Do you provide studio rent and on-location shoots?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Yes, we offer studio rent at our fully equipped studio in Kochi for photography, video shoots,
                                        podcast recording, and live streaming. In addition, we also undertake on-location and
                                        outdoor shoots, including weddings, save the date shoots, family photoshoots, and brand
                                        productions, based on client requirements.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    How can we book a shoot or production service?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Booking with our production house is simple. You can contact us through our website, phone,
                                    whatsapp, or social media channels. Once we understand your requirement, we’ll guide you
                                    through the process, suggest the best approach, and schedule the shoot at our studio or your
                                    preferred location.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-contact-us" id="page-contact-us">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">For Studio Service <span> Inquiry</span></h2>
                    </div>
                    <div class="page-contact-box parallaxie" style="margin-top: 50px;">
                        <div class="contact-us-form mt-5">
                            <div class="member-contact-form contact-form">
                                <form id="studiocontactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                    @csrf
                                    <div class="row">                                
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="fname" class="form-control" id="fname" placeholder="First name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="lname" class="form-control" id="lname" placeholder="Last name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="phone" class="form-control" id="phone" placeholder="Enter Your Phone No." required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="email" name ="email" class="form-control" id="email" placeholder="Enter Your E-mail" required>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-12 mb-4">
                                            <select class="form-control" name="service" id="service" required>
                                                <option value="" disabled selected>Select Service</option>
                                                @foreach($services as $service)
                                                <option value="{{$service->caption}}">{{$service->caption}}</option>
                                                @endforeach
                                            </select>
                                            <div class="help-block with-errors"></div>
                                        </div>
                                        <div class="form-group col-md-12 mb-5">
                                            <textarea name="message" class="form-control" id="message" rows="4" placeholder="Write Message"></textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>
        
                                        <div class="col-md-12">
                                            <button type="submit" class="btn-default btn-highlighted"><span>submit message</span></button>
                                            <div id="msgSubmit" class="h3 hidden"></div>
                                        </div>
                                    </div>
                                </form>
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
                                        <div class="testimonial-company-logo">
                                        <!-- <img src="{{asset('web/assets/images/company-logo.svg')}}" alt=""> -->
                                        </div>
                                        <div class="testimonial-quote">
                                        <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>" The Thadathil Digital Studio team was with us throughout our wedding program
                                            and made us feel completely comfortable from start to finish. They captured
                                            beautiful, memorable moments without ever being intrusive. The photos turned out
                                            amazing, and the wedding album they delivered was simply perfect. Very
                                            professional, friendly, and easy to approach. We’re truly happy we chose them for
                                            our big day "</p>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                        <figure class="image-anime">
                                            <img src="{{asset('web/assets/images/author-1.jpg')}}" alt="">
                                        </figure>
                                        </div>
                                        <div class="author-content">
                                        <h3>Wedding Team</h3>
                                        <!-- <p>Manager</p> -->
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-company-logo">
                                                <!-- <img src="{{asset('web/assets/images/company-logo.svg')}}" alt=""> -->
                                        </div>
                                        <div class="testimonial-quote">
                                        <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>“ We booked Thadathil Digital Studio for our save the date shoot, and it was a
                                            wonderful experience. The team came all the way to our location and captured
                                            stunning shots that reflected our story beautifully. They were creative, patient, and
                                            made the shoot feel fun and relaxed. Highly recommended for anyone looking for
                                            natural and meaningful photos ”
                                        </p>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                        <figure class="image-anime">
                                            <img src="{{asset('web/assets/images/author-2.jpg')}}" alt="">
                                        </figure>
                                        </div>
                                        <div class="author-content">
                                        <h3>Save the Date </h3>
                                        <!-- <p>Manager, Kuwait</p> -->
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-company-logo">
                                            <!-- <img src="{{asset('web/assets/images/company-logo.svg')}}" alt=""> -->
                                        </div>
                                        <div class="testimonial-quote">
                                        <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>“ We chose Thadathil Digital Studio for our baby’s photoshoot, and we couldn’t be
                                            more satisfied. The team was incredibly patient and helped manage our baby
                                            throughout the session. They handled everything with so much care and warmth,
                                            and the pictures of our son turned out absolutely wonderful. Thank you for giving us
                                            memories we’ll cherish forever ”
                                        </p>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                        <figure class="image-anime">
                                            <img src="{{asset('web/assets/images/author-2.jpg')}}" alt="">
                                        </figure>
                                        </div>
                                        <div class="author-content">
                                        <h3>Baby Photoshoot</h3>
                                        <!-- <p>Manager,Pindimana</p> -->
                                        </div>
                                    </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                    <div class="testimonial-header">
                                        <div class="testimonial-company-logo">
                                            <!-- <img src="{{asset('web/assets/images/company-logo.svg')}}" alt=""> -->
                                        </div>
                                        <div class="testimonial-quote">
                                        <img src="{{asset('web/assets/images/testimonial-quote.svg')}}" alt="">
                                        </div>
                                    </div>
                                    <div class="testimonial-content">
                                        <p>“ Our family had a sudden get-together and wanted a quick photoshoot. When we
                                        contacted Thadathil Digital Studio, the response was very friendly and reassuring.
                                        Since our grandparents couldn’t travel long distances, the team kindly came to our
                                        home and arranged everything there. The entire experience was smooth and
                                        comfortable, and the photos captured our family moments beautifully. Thank you so
                                        much, and best wishes to the team! ”
                                        </p>
                                    </div>
                                    <div class="testimonial-body">
                                        <div class="author-image">
                                        <figure class="image-anime">
                                            <img src="{{asset('web/assets/images/author-2.jpg')}}" alt="">
                                        </figure>
                                        </div>
                                        <div class="author-content">
                                        <h3>Family Photoshoot</h3>
                                        <!-- <p>Manager,Pindimana</p> -->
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
                                    <a href="tel:+91123456789">+919947699837</a>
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
    <!-- Enquiry Modal -->
    <div class="modal fade" id="enquiryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #4e73df, #1cc88a);">
                    <h5 class="modal-title fw-bold">Quick Enquiry</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light" id="modalBody">
                </div>
                <a href="#page-contact-us" class="text-white">
                    <button type="button" class="btn-default m-4">
                        Book Now
                    </button>
                </a>
            </div>
        </div>
    </div>
     <!-- Enquiry Modal -->
@push('scripts')
    <script>
       $(document).on('click', '.loadContent', function (e) 
       {
            e.preventDefault();
            var parent = $(this).closest('.post-item');
            var content = parent.find('.hiddenData').html();
            var title = parent.find('h2 a').text();
            $('#enquiryModal .modal-title').text(title);
            $('#enquiryModal .modal-body').html(content);

        });

        $(document).on('click', '.bookNow', function(e) {
            e.preventDefault();
            var content = $('#bookNowContent').html();
            $('#enquiryModal .modal-title').text('Book Now');
            $('#enquiryModal .modal-body').html(content);
        });
    </script>
    <script>
    var contactForm = $('#studiocontactForm');
    contactForm.submit(function(e) {
        e.preventDefault();
        var formData = contactForm.serialize();
        $.ajax({
            url: "{{ route('frontend.studioEnquiry') }}",
            type: "POST",
            data: formData,
            success: function(response) {
                $('#msgSubmit').removeClass('hidden').addClass('h3 text-success').text(response.message);
                contactForm[0].reset();
            },
            error: function(xhr) {
                $('#msgSubmit').removeClass('hidden').addClass('h3 text-danger').text('An error occurred. Please try again.');
            }
        });
    });
    </script>
@endpush
</x-frontend-layout>