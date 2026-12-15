@extends('layouts.app')

@section('content')
<section id="blog" style="padding:100px 5%">
    <div class="blog-inner">
        <div class="blog-head reveal">
            <span class="section-label">Market Insights</span>
            <h2 class="section-title">Latest from Our <span class="gold-text">Experts</span></h2>
        </div>
        <div class="blog-grid reveal">
            @foreach($posts as $post)
            <div class="blog-card">
                <div class="blog-img"><img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}"></div>
                <div class="blog-body">
                    <span class="blog-tag">{{ $post->category }}</span>
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                    <div class="blog-meta"><span>{{ $post->published_at?->format('F Y') }}</span><a href="{{ route('blog.show', $post) }}" rel="noreferrer">Read &rarr;</a></div>
                </div>
            </div>
            @endforeach
        </div>
        <div style="text-align:center;margin-top:30px">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection
