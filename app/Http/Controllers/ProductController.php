<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Filter;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Queries\ProductFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'filter' => ['nullable', 'integer', 'exists:filter,filter_id'],
        ]);

        $lang = $request->query('lang', 'uk');
        $filterId = $request->query('filter');

        $query = Product::with([
            'translations' => function ($q) use ($lang) {
                $q->whereIn('locale', [$lang, 'uk']);
            },
            'filters',
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('translations', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        if ($filterId) {
            $query->whereHas('filters', function ($q) use ($filterId) {
                $q->where('filter.filter_id', $filterId);
            });
        }

        $products = $query->paginate(10)->withQueryString();
        $filters = Filter::orderBy('filter_name')->get();

        return view('product.index', compact('products', 'filters', 'lang', 'filterId'));
    }

    public function show(Product $product)
    {
        $product->load(['translations', 'filters']);

        return view('product.show', compact('product'));
    }

    public function admin(Request $request, ProductFilter $filter)
    {
        Gate::authorize('manageProducts');

        $input = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category_id' => ['nullable', 'integer'],
            'filter_id' => ['nullable', 'integer', 'exists:filter,filter_id'],
            'sort' => ['nullable', 'string', 'max:30'],
        ]);

        $products = $filter->apply($input)
            ->paginate(10)
            ->withQueryString();

        $filters = Filter::orderBy('filter_name')->pluck('filter_name', 'filter_id');
        $lang = $request->query('lang', 'uk');

        return view('product.admin', compact('products', 'filters', 'lang'));
    }

    public function create()
    {
        Gate::authorize('manageProducts');

        $filters = Filter::orderBy('filter_name')->get();

        return view('product.create', compact('filters'));
    }

    public function store(ProductRequest $request)
    {
        Gate::authorize('manageProducts');

        $data = $request->validated();

        $product = Product::create(Arr::only($data, ['price', 'quantity']));

        ProductTranslation::create([
            'product_id' => $product->id,
            'locale' => 'uk',
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        $product->filters()->sync($data['filters'] ?? []);

        return redirect()->route('product.admin')->with('success', 'Товар додано до каталогу.');
    }

    public function edit(Product $product)
    {
        Gate::authorize('manageProducts');

        $product->load(['translations', 'filters']);
        $filters = Filter::orderBy('filter_name')->get();
        $selectedFilters = $product->filters->pluck('filter_id')->all();

        return view('product.edit', compact('product', 'filters', 'selectedFilters'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        Gate::authorize('manageProducts');

        $data = $request->validated();

        $product->update(Arr::only($data, ['price', 'quantity']));

        $translation = $product->translations()->where('locale', 'uk')->first();
        if ($translation) {
            $translation->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);
        }

        $product->filters()->sync($data['filters'] ?? []);

        return redirect()->route('product.admin')->with('success', 'Дані товару оновлено.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('manageProducts');

        $product->filters()->detach();
        $product->translations()->delete();
        $product->delete();

        return redirect()->route('product.admin')->with('success', 'Товар видалено.');
    }
}
