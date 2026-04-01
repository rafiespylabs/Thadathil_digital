<x-frontend-layout>
    <div class="page-header parallaxie" style="background-image: url('{{asset('web/assets/images/bg/about.jpg')}}');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                    <h1 class="wow fadeInUp" data-cursor="-opaque">Contact us</h1>
                    <nav class="wow fadeInUp" data-wow-delay="0.2s">
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="./">home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">contact us</li>
                        </ol>
                    </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-contact-us">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                    <h3 class="wow fadeInUp">contact us</h3>
                    <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Do you have questions? <span>ask us anytime</span>
                    </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-contact-box parallaxie">
                    <div class="contact-info-list">
                        <div class="contact-info-item wow fadeInUp">
                        <div class="icon-box">
                            <img src="images/icon-phone-accent.svg" alt="">
                        </div>
                        <div class="contact-info-content">
                            <h3>contact us</h3>
                            <!-- <p>
                            <a href="tel:+91123456789">+91-123 456 789</a>
                            </p> -->
                            <p>
                            <a href="tel:+919947699837">+91 99476 99837</a>
                            </p>
                        </div>
                        </div>
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="icon-box">
                            <img src="images/icon-mail-accent.svg" alt="">
                        </div>
                        <div class="contact-info-content">
                            <h3>e-mail us</h3>
                            <p>
                            <a href="mailto:thadathildigitalmarketing@gmail.com">thadathildigitalmarketing@gmail.com</a>
                            </p>
                        </div>
                        </div>
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="icon-box">
                            <img src="images/icon-location.svg" alt="">
                        </div>
                        <div class="contact-info-content">
                            <h3>Our Location</h3>
                            <p>THADATHIL GROUP OF COMPANIES,1st FLOOR, <br>
                                CASTLE OF DREAMS BUILDING,CHOONDY,<br> 
                                VADAYAMPADY P.O., ERNAKULAM: 682308</p>
                        </div>
                        </div>
                    </div>
                    <div class="contact-us-form">
                        <div class="section-title dark-section wow fadeInUp">
                        <h2 class="wow fadeInUp" data-cursor="-opaque">Get in touch with us</h2>
                        </div>
                        <div class="member-contact-form contact-form">
                        <form id="contactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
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
                                <input type="email" name="email" class="form-control" id="email" placeholder="Enter Your E-mail" required>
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
                                <button type="submit" class="btn-default btn-highlighted">
                                <span>submit message</span>
                                </button>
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
    <div class="google-map">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="google-map-iframe">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3929.5632690458965!2d76
.4411054!3d9.970246299999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b08
754c7229f03f%3A0xcae495f8c9ffa3bb!2sThadathil%20Digital%20Studio%20-%20Photography
%2C%20Videography%2C%20Portfolio%20Shoot%2C%20Podcast%20Recordings%2C%20W
edding%20Shoot%20%26%20Live!5e0!3m2!1sen!2sin!4v1769767667505!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>