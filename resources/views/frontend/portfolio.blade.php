<x-frontend-layout>
    <div class="page-header parallaxie" style="background-image: url('{{asset('web/assets/images/bg/projects.jpg')}}');">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">Our projects</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">project</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <div class="page-projects">
        <div class="container">
            <div class="row">
                @foreach($portfolios as $portfolio)
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp">
                        <div class="project-image">
                            <a href="#" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset($portfolio->image) }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="#">{{$portfolio->category->category_name ?? ''}}</a></p>
                            <h3><a href="#">{{$portfolio->caption}}</a></h3>
                        </div>
                    </div>
                </div>
                @endforeach
            <!-- <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('web/assets/images/works/work2.png') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">Digital Marketing</a></p>
                            <h3><a href="project-single.html">ILLI</a></h3>
                        </div>
                    </div>
                </div>
               <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('web/assets/images/works/work3.png') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">Digital Marketing</a></p>
                            <h3><a href="project-single.html">Ayuryogakuwa</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="0.6s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{ asset('web/assets/images/works/work4.jpg') }}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">Studio</a></p>
                            <h3><a href="project-single.html">Best Guide for Choosing Studio Services in Kochi: A Practical Decision Framework</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="0.8s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="images/project-5.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">vulnerabilities</a></p>
                            <h3><a href="project-single.html">Real-time network monitoring systems</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="1s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="images/project-6.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">encryption</a></p>
                            <h3><a href="project-single.html">Vulnerability management lifecycle project</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="1.2s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="images/project-7.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">authentication</a></p>
                            <h3><a href="project-single.html">Behavioral analytics for cyber threats</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="1.4s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="images/project-8.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">vulnerabilities</a></p>
                            <h3><a href="project-single.html">Adaptive security architecture design</a></h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="project-item wow fadeInUp" data-wow-delay="1.6s">
                        <div class="project-image">
                            <a href="project-single.html" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="images/project-9.jpg" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="project-content">
                            <p><a href="project-single.html">authentication</a></p>
                            <h3><a href="project-single.html">Behavioral analytics for cyber threats</a></h3>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</x-frontend-layout>