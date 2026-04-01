<x-frontend-layout>
@push('styles')
<style>
.sitemap ul {
    list-style: none;
    padding-left: 20px;
}

.sitemap li {
    position: relative;
    padding: 8px 0 8px 20px;
}

.sitemap li::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    border-left: 2px solid #ccc;
    height: 100%;
}

.sitemap li::after {
    content: "";
    position: absolute;
    top: 16px;
    left: 0;
    border-top: 2px solid #ccc;
    width: 15px;
}

.sitemap li:last-child::before {
    height: 16px;
}

.sitemap a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
}

.sitemap a:hover {
    color: #0073e6;
}
</style>
@endpush
<div class="our-services">
    <div class="container">
        <div class="row section-row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h3 class="wow fadeInUp">sitemap</h3>
                    <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Explore Our Website Structure <span>Navigate with Ease</span></h2>
                </div>
                <div class="col-lg-12 mt-5">
                    <div class="sitemap d-flex justify-content-center align-items-center">
                        <ul class="wow fadeInUp" data-wow-delay="0.4s">
                            <li>
                                <a href="/">Home</a>
                            </li>

                            <li>
                                <a href="/about-us">About Us</a>
                            </li>
                            <li>
                                <a href="/digital-services">Services</a>
                                <ul>
                                    @foreach($services as $service)
                                        <li><a href="/digital-service-details/{{ $service->slug}}">{{ $service->caption }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                            <li>
                                <a href="/portfolio">Projects</a>
                            </li>
                            <li>
                                <a href="/studio-service-kochi">Studio Services</a>
                            </li>
                            <li>
                                <a href="/blogs">Blog</a>
                            </li>

                            <li>
                                <a href="/contact-us">Contact</a>
                            </li>
                            <li>
                                <a href="/terms_conditions">Terms & Conditions</a>
                            </li>
                            <li>
                                <a href="/privacy-policy">Privacy Policy</a>
                            </li>
                            <li>
                                <a href="/sitemap">Sitemap</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</x-frontend-layout>