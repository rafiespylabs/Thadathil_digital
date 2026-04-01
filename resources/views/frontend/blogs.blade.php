<x-frontend-layout>
    <div class="page-header parallaxie" style="background-image: url('{{asset('web/assets/images/bg/blog.jpg')}}');">
        <div class="container">
            <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="page-header-box">
                <h1 class="wow fadeInUp" data-cursor="-opaque">Latest blog</h1>
                <nav class="wow fadeInUp" data-wow-delay="0.2s">
                    <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="./">home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">blog</li>
                    </ol>
                </nav>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div class="page-blog">
        <div class="container">
            <div class="row">
            @foreach($blogs as $blog)
            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp">
                    <div class="post-featured-image">
                        <a href="{{ route('frontend.blog-details', $blog->slug) }}" data-cursor-text="View">
                        <figure class="image-anime">
                            <img src="{{asset($blog->blog_image)}}" alt="{{$blog->title}}">
                        </figure>
                        </a>
                    </div>
                    <div class="post-item-content">
                        <div class="post-item-body">
                            <h2>
                                <a href="{{ route('frontend.blog-details', $blog->slug) }}">{{$blog->title}}</a>
                            </h2>
                        </div>
                        <div class="post-item-btn">
                            <a href="{{ route('frontend.blog-details', $blog->slug) }}" class="post-btn">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="0.2s">
                <div class="post-featured-image">
                    <a href="blog-single.html" data-cursor-text="View">
                    <figure class="image-anime">
                        <img src="{{asset('web/assets/images/post-2.jpg')}}" alt="">
                    </figure>
                    </a>
                </div>
                <div class="post-item-content">
                    <div class="post-item-body">
                    <h2>
                        <a href="blog-single.html">Closing Security Gaps with Innovation</a>
                    </h2>
                    </div>
                    <div class="post-item-btn">
                    <a href="blog-single.html" class="post-btn">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="0.4s">
                <div class="post-featured-image">
                    <a href="blog-single.html" data-cursor-text="View">
                    <figure class="image-anime">
                        <img src="{{asset('web/assets/images/post-4.jpg')}}" alt="">
                    </figure>
                    </a>
                </div>
                <div class="post-item-content">
                    <div class="post-item-body">
                    <h2>
                        <a href="blog-single.html">BianLian Focuses on Data Extortion</a>
                    </h2>
                    </div>
                    <div class="post-item-btn">
                    <a href="blog-single.html" class="post-btn">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="0.6s">
                <div class="post-featured-image">
                    <a href="blog-single.html" data-cursor-text="View">
                    <figure class="image-anime">
                        <img src="{{asset('web/assets/images/post-4.jpg')}}" alt="">
                    </figure>
                    </a>
                </div>
                <div class="post-item-content">
                    <div class="post-item-body">
                    <h2>
                        <a href="blog-single.html">The Role of Artificial Intelligence Cyber Defense</a>
                    </h2>
                    </div>
                    <div class="post-item-btn">
                    <a href="blog-single.html" class="post-btn">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="0.8s">
                <div class="post-featured-image">
                    <a href="blog-single.html" data-cursor-text="View">
                    <figure class="image-anime">
                        <img src="{{asset('web/assets/images/post-5.jpg')}}" alt="">
                    </figure>
                    </a>
                </div>
                <div class="post-item-content">
                    <div class="post-item-body">
                    <h2>
                        <a href="blog-single.html">Protecting Your Business from Insider Threats</a>
                    </h2>
                    </div>
                    <div class="post-item-btn">
                    <a href="blog-single.html" class="post-btn">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="post-item wow fadeInUp" data-wow-delay="1s">
                <div class="post-featured-image">
                    <a href="blog-single.html" data-cursor-text="View">
                    <figure class="image-anime">
                        <img src="{{asset('web/assets/images/post-6.jpg')}}" alt="">
                    </figure>
                    </a>
                </div>
                <div class="post-item-content">
                    <div class="post-item-body">
                    <h2>
                        <a href="blog-single.html">How to Choose the Right Endpoint Security</a>
                    </h2>
                    </div>
                    <div class="post-item-btn">
                    <a href="blog-single.html" class="post-btn">
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    </div>
                </div>
                </div>
            </div> -->
            <!-- <div class="col-lg-12">
                <div class="page-pagination wow fadeInUp" data-wow-delay="1.2s">
                <ul class="pagination">
                    <li>
                    <a href="#">
                        <i class="fa-solid fa-angle-left"></i>
                    </a>
                    </li>
                    <li class="active">
                    <a href="#">1</a>
                    </li>
                    <li>
                    <a href="#">2</a>
                    </li>
                    <li>
                    <a href="#">3</a>
                    </li>
                    <li>
                    <a href="#">
                        <i class="fa-solid fa-angle-right"></i>
                    </a>
                    </li>
                </ul>
                </div>
            </div> -->
            </div>
        </div>
    </div>
</x-frontend-layout>
