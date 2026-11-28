<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Filter;
use App\Queries\BlogFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $lang = $request->query('lang', app()->getLocale() ?: 'uk');

        $query = Blog::query()->with(['category', 'filters']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('filter_id')) {
            $filterId = $request->input('filter_id');
            $query->whereHas('filters', fn ($q) => $q->whereKey($filterId));
        }

        $blogs = $query->orderByDesc('dt_created')->paginate(10)->withQueryString();
        $categories = Category::orderBy('category_name')->pluck('category_name', 'category_id');
        $filters = Filter::orderBy('filter_name')->pluck('filter_name', 'filter_id');

        return view('blog.index', compact('blogs', 'categories', 'filters', 'lang'));
    }

    public function show(Request $request, Blog $blog)
    {
        $lang = $request->query('lang', app()->getLocale() ?: 'uk');
        $blog->load(['category', 'filters']);

        return view('blog.show', compact('blog', 'lang'));
    }

    public function admin(Request $request, BlogFilter $filter)
    {
        $input = $request->validate([
            'title' => ['nullable', 'string', 'max:200'],
            'categoryName' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer', 'exists:category,category_id'],
            'filter_id' => ['nullable', 'integer', 'exists:filter,filter_id'],
            'sort' => ['nullable', 'string', 'max:30'],
        ]);

        $blogs = $filter->apply($input)
            ->paginate(10)
            ->withQueryString();

        return view('blog.admin', [
            'blogs' => $blogs,
            'categories' => Category::orderBy('category_name')->pluck('category_name', 'category_id'),
            'filters' => Filter::orderBy('filter_name')->pluck('filter_name', 'filter_id'),
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Blog::class);

        $categories = Category::orderBy('category_name')->pluck('category_name', 'category_id');
        $filters = Filter::orderBy('filter_name')->get();

        return view('blog.create', compact('categories', 'filters'));
    }

    public function store(BlogRequest $request)
    {
        Gate::authorize('create', Blog::class);

        $data = $request->validated();

        $blog = Blog::create([
            ...Arr::except($data, ['filters']),
            'user_id' => auth()->id(),
            'dt_created' => now(),
            'dt_updated' => now(),
        ]);

        $blog->filters()->sync($data['filters'] ?? []);

        return redirect()->route('blog.admin')->with('success', 'Запис створено.');
    }

    public function edit(Blog $blog)
    {
        Gate::authorize('update', $blog);

        $categories = Category::orderBy('category_name')->pluck('category_name', 'category_id');
        $filters = Filter::orderBy('filter_name')->get();
        $selectedFilters = $blog->filters->pluck('filter_id')->all();

        return view('blog.edit', compact('blog', 'categories', 'filters', 'selectedFilters'));
    }

    public function update(BlogRequest $request, Blog $blog)
    {
        Gate::authorize('update', $blog);

        $data = $request->validated();

        $blog->update([
            ...Arr::except($data, ['filters']),
            'dt_updated' => now(),
        ]);

        $blog->filters()->sync($data['filters'] ?? []);

        return redirect()->route('blog.admin')->with('success', 'Запис оновлено.');
    }

    public function destroy(Blog $blog)
    {
        Gate::authorize('delete', $blog);

        $blog->filters()->detach();
        $blog->delete();

        return redirect()->route('blog.admin')->with('success', 'Запис видалено.');
    }
}
