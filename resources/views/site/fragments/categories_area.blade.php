<div class="room-area pt-60">
    <div class="container">
        <div class="blog-area">
            <div class="container">
                <div class="section-title" data-aos="fade-up" data-aos-duration="1200">
                    <h2>{{ dtrans('messages.categories.title') }}</h2>
                    <p>{{ dtrans('messages.categories.subtitle') }}</p>
                </div>

                <div class="row justify-content-center">
                    @foreach ($categories->take(6) as $category)
                    <div class="col-lg-2 col-md-3">
                        <div class="content-blog blog-grid" data-aos="fade-up" data-aos-duration="1200">
                            <div class="inner">
                                <div class="thumbnail">
                                    <a href="{{ route('categories.show', $category->id) }}">
                                        <img src="{{ bucket($category->image) }}" alt="Category Image">
                                    </a>
                                    
                                </div>
                                <div class="blog-category text-center mt-3" data-aos="fade-up" data-aos-duration="1200">
                                    <a href="{{ route('categories.show', $category->id) }}">{{ $category->name }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
</div>
