<x-frontend-layout>
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="wow fadeInUp" data-cursor="-opaque">{{$blog->title}}</h1>
                        <nav class="wow fadeInUp" data-wow-delay="0.2s">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="/">home</a></li>
                                <li class="breadcrumb-item"><a href="/blogs">blog</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{$blog->title}}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-single-post">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="post-image">
                        <figure class="image-anime reveal">
                            <img src="{{ asset( $blog->blog_image) }}" alt="{{$blog->title}}">
                        </figure>
                    </div>
                    <div class="post-content">
                        <div class="post-entry">
                            <p class="wow fadeInUp">{!!$blog->content!!}</p>
                            <blockquote class="wow fadeInUp" data-wow-delay="0.4s">
                            <p>{{$blog->quote}}</p>
                            </blockquote>
                            <p>{{$blog->nutshell}}</p>
                        </div>
                        <div class="post-tag-links">
                            <!-- <div class="row align-items-center">
                                <div class="col-lg-8">
                                    <div class="post-tags wow fadeInUp" data-wow-delay="0.5s">
                                    <span class="tag-links"> Tags: <a href="#">security</a>
                                        <a href="#">protection</a>
                                        <a href="#">innovation</a>
                                    </span>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="post-social-sharing wow fadeInUp" data-wow-delay="0.5s">
                                    <ul>
                                        <li>
                                        <a href="#">
                                            <i class="fa-brands fa-facebook-f"></i>
                                        </a>
                                        </li>
                                        <li>
                                        <a href="#">
                                            <i class="fa-brands fa-linkedin-in"></i>
                                        </a>
                                        </li>
                                        <li>
                                        <a href="#">
                                            <i class="fa-brands fa-instagram"></i>
                                        </a>
                                        </li>
                                        <li>
                                        <a href="#">
                                            <i class="fa-brands fa-x-twitter"></i>
                                        </a>
                                        </li>
                                    </ul>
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
