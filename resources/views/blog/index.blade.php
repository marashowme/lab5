@extends('layouts.app')

@section('title', 'Блог магазину')

@section('content')
    @php $lang = $lang ?? request('lang', 'uk'); @endphp

    <style>
        .blog-head { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:8px; }
        .blog-head h1 { margin:0; font-size:28px; }
        .blog-sub { color:#6b7280; margin:0 0 24px; }
        .blog-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
        .blog-pill { padding:5px 12px; border-radius:999px; background:#f1f5f9; color:#334155; text-decoration:none; font-weight:700; font-size:13px; }
        .blog-pill.active { background:#2563eb; color:#fff; }
        .blog-btn { background:#2563eb; color:#fff; border:none; padding:9px 18px; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; text-decoration:none; display:inline-block; }
        .blog-btn:hover { background:#1d4ed8; }
        .blog-btn.ghost { background:#f1f5f9; color:#334155; }
        .blog-btn.ghost:hover { background:#e2e8f0; }

        .blog-filters { display:flex; flex-wrap:wrap; gap:10px; background:#f9fafb; border:1px solid #e5e7eb; border-radius:12px; padding:14px; margin-bottom:24px; }
        .blog-filters input[type="text"], .blog-filters select { padding:9px 12px; border:1px solid #d1d5db; border-radius:8px; font-size:14px; background:#fff; outline:none; }
        .blog-filters input[type="text"] { flex:1; min-width:200px; }
        .blog-filters input:focus, .blog-filters select:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.15); }

        .blog-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(290px, 1fr)); gap:22px; }
        .blog-empty { grid-column:1 / -1; text-align:center; color:#6b7280; padding:50px 0; background:#f9fafb; border-radius:12px; }
        .blog-pagination { margin-top:28px; }
    </style>

    <div class="blog-head">
        <h1>Блог комп'ютерної техніки</h1>
        <div class="blog-actions">
            <strong style="font-size:14px;">Мова:</strong>
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'uk', 'page' => null]) }}"
               class="blog-pill {{ $lang === 'uk' ? 'active' : '' }}">UA</a>
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'en', 'page' => null]) }}"
               class="blog-pill {{ $lang === 'en' ? 'active' : '' }}">EN</a>

            @can('manage blog')
                <a href="{{ route('blog.admin') }}" class="blog-btn ghost">⚙ Адміністрування</a>
            @endcan
        </div>
    </div>
    <p class="blog-sub">Новини, огляди комплектуючих та поради покупцям.</p>

    <form method="GET" action="{{ route('blog.index') }}" class="blog-filters">
        <input type="hidden" name="lang" value="{{ $lang }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Пошук за заголовком...">

        <select name="category_id" onchange="this.form.submit()">
            <option value="">Усі категорії</option>
            @foreach ($categories as $id => $name)
                <option value="{{ $id }}" @selected(request('category_id') == $id)>{{ $name }}</option>
            @endforeach
        </select>

        <select name="filter_id" onchange="this.form.submit()">
            <option value="">Усі мітки</option>
            @foreach ($filters as $id => $name)
                <option value="{{ $id }}" @selected(request('filter_id') == $id)>{{ $name }}</option>
            @endforeach
        </select>

        <button type="submit" class="blog-btn">Знайти</button>
        <a href="{{ route('blog.index', ['lang' => $lang]) }}" class="blog-btn ghost">Скинути</a>
    </form>

    <div class="blog-grid">
        @forelse ($blogs as $blog)
            @include('blog._item', ['blog' => $blog, 'lang' => $lang])
        @empty
            <div class="blog-empty">Записів поки немає.</div>
        @endforelse
    </div>

    <div class="blog-pagination">
        {{ $blogs->links() }}
    </div>
@endsection
