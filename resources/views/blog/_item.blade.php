@php
    $trans = method_exists($blog, 'getTranslation') ? $blog->getTranslation($lang) : null;

    $title = $trans?->title ?? $blog->title;
    $text  = $trans?->description
        ?? $trans?->short_description
        ?? $blog->description
        ?? $blog->short_description
        ?? $blog->excerpt
        ?? null;

    $img = $blog->image ?? null;
    if ($img && !\Illuminate\Support\Str::startsWith($img, ['http://', 'https://', '/'])) {
        $img = asset('storage/' . $img);
    }
@endphp

<style>
    .blog-card { display:flex; flex-direction:column; background:#fff; border:1px solid #e5e7eb; border-radius:14px; overflow:hidden; transition:box-shadow .2s, transform .2s; }
    .blog-card:hover { box-shadow:0 10px 28px rgba(0,0,0,.10); transform:translateY(-3px); }
    .blog-card__cover { position:relative; height:170px; background:linear-gradient(135deg,#3b82f6,#8b5cf6); display:flex; align-items:center; justify-content:center; font-size:44px; }
    .blog-card__cover img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; }
    .blog-card__cat { position:absolute; top:12px; left:12px; z-index:1; background:rgba(255,255,255,.95); color:#1e3a8a; font-size:12px; font-weight:700; padding:4px 10px; border-radius:999px; }
    .blog-card__body { display:flex; flex-direction:column; flex:1; padding:18px; }
    .blog-card__meta { font-size:12px; color:#9ca3af; margin-bottom:8px; }
    .blog-card__title { margin:0 0 8px; font-size:18px; line-height:1.3; }
    .blog-card__title a { color:#111; text-decoration:none; }
    .blog-card__title a:hover { color:#2563eb; }
    .blog-card__text { color:#4b5563; font-size:14px; line-height:1.5; margin:0 0 14px; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    .blog-card__tags { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:14px; }
    .blog-tag { background:#e0e7ff; color:#3730a3; font-size:11px; font-weight:600; padding:3px 9px; border-radius:999px; }
    .blog-card__more { margin-top:auto; color:#2563eb; font-weight:700; font-size:14px; text-decoration:none; }
    .blog-card__more:hover { text-decoration:underline; }
</style>

<article class="blog-card">
    <div class="blog-card__cover">
        📰
        @if ($img)
            <img src="{{ $img }}" alt="{{ $title }}" loading="lazy" onerror="this.style.display='none'">
        @endif
        @if ($blog->category)
            <span class="blog-card__cat">{{ $blog->category->category_name }}</span>
        @endif
    </div>

    <div class="blog-card__body">
        <div class="blog-card__meta">
            Автор: Редакція · {{ $blog->dt_created ? $blog->dt_created->format('d.m.Y') : '—' }}
        </div>

        <h2 class="blog-card__title">
            <a href="{{ route('blog.show', $blog) }}">{{ $title }}</a>
        </h2>

        @if ($text)
            <p class="blog-card__text">{{ $text }}</p>
        @endif

        @if ($blog->filters->isNotEmpty())
            <div class="blog-card__tags">
                @foreach ($blog->filters as $f)
                    <span class="blog-tag">{{ $f->filter_name }}</span>
                @endforeach
            </div>
        @endif

        <a href="{{ route('blog.show', $blog) }}" class="blog-card__more">Читати далі →</a>
    </div>
</article>
