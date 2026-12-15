@extends('layouts.app')

@section('content')
<section id="blog" style="padding:100px 5%">
    <div class="blog-inner" style="max-width:800px;margin:0 auto">
        <article style="background:var(--bg3);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden">
            <div class="blog-img" style="height:400px"><img src="{{ asset($post->featured_image) }}" alt="{{ $post->title }}" style="height:100%"></div>
            <div class="blog-body" style="padding:40px">
                <span class="blog-tag">{{ $post->category }}</span>
                <h1 style="font-family:var(--font-head);font-size:2.5rem;margin-bottom:16px;line-height:1.3">{{ $post->title }}</h1>
                <p style="font-size:1.1rem;color:var(--muted);line-height:1.8;margin-bottom:24px">{{ $post->excerpt }}</p>
                <div class="blog-meta" style="border-top:1px solid var(--border);padding-top:20px">
                    <span>{{ $post->published_at?->format('F d, Y') }}</span>
                    <span style="margin-left:20px">{{ $post->category }}</span>
                </div>
                <div style="margin-top:40px;line-height:1.8;color:var(--muted);font-size:1.05rem">
                    {!! $post->content !!}
                </div>
            </div>
        </article>
        <div style="margin-top:50px;padding-top:30px;border-top:1px solid var(--border)">
            <h3 style="font-family:var(--font-head);font-size:1.5rem;margin-bottom:20px;color:var(--gold2)">Related Articles</h3>
            <div class="blog-grid" style="grid-template-columns:repeat(2,1fr);gap:28px">
                @foreach($recentPosts as $related)
                <div class="blog-card">
                    <div class="blog-img"><img src="{{ asset($related->featured_image) }}" alt="{{ $related->title }}"></div>
                    <div class="blog-body">
                        <span class="blog-tag">{{ $related->category }}</span>
                        <h3>{{ $related->title }}</h3>
                        <p>{{ $related->excerpt }}</p>
                        <div class="blog-meta"><span>{{ $related->published_at?->format('F Y') }}</span><a href="{{ route('blog.show', $related) }}" rel="noreferrer">Read &rarr;</a></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
