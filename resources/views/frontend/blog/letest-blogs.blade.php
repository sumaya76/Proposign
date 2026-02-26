<div class="sidebar__widget widget-blog-posts">
    <h4 class="sidebar__widget-title">Latest Blogs</h4>
    <div class="sidebar__post-list">
        @foreach ($blogs as $blog)
        <div class="sidebar__post-item">
            <div class="sidebar__post-thumb">
                <a href="{{ route('blog') }}">
                    <img src="{{ asset($blog->image) }}" loading="lazy" alt="{{ $blog->title }}">
                </a>
            </div>
            <div class="sidebar__post-content">
                <h5 class="title">
                    <a class="truncate-2-custom" href="{{ route('blog') }}">{{ $blog->title }}</a>
                </h5>
                <span class="date">
                    <i class="fas fa-calendar-alt"></i>
                    {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}
                </span>
            </div>
        </div>
        @endforeach
    </div>
</div>
