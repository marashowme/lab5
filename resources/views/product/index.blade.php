@extends('layouts.app')

@section('title', 'Каталог товарів')

@section('content')
    <style>
        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .page-head h1 { margin: 0; font-size: 26px; }

        .lang-switch {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }
        .lang-switch .pill {
            padding: 5px 12px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
        }
        .lang-switch .pill.active { background: #2563eb; color: #fff; }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }
        .search-form { display: flex; gap: 8px; }
        .search-form input[type="text"] {
            padding: 9px 14px;
            width: 260px;
            max-width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        .search-form input[type="text"]:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .15);
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover { background: #1d4ed8; }

        .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
        .chip {
            padding: 6px 14px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .chip:hover { background: #e2e8f0; }
        .chip.active { background: #2563eb; color: #fff; }

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }
        .nice-table { width: 100%; border-collapse: collapse; font-size: 15px; }
        .nice-table thead th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            text-align: left;
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }
        .nice-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .nice-table tbody tr:last-child td { border-bottom: none; }
        .nice-table tbody tr:hover { background: #f8fafc; }

        .col-num { color: #9ca3af; width: 40px; }
        .col-name a { color: #111; text-decoration: none; font-weight: 700; }
        .col-name a:hover { color: #2563eb; }
        .col-desc { color: #4b5563; max-width: 340px; }
        .col-price { font-weight: 700; white-space: nowrap; }

        .badge {
            display: inline-block;
            background: #e0e7ff;
            color: #3730a3;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            margin: 0 4px 4px 0;
            white-space: nowrap;
        }
        .muted { color: #9ca3af; }

        .stock {
            display: inline-block;
            min-width: 32px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 8px;
            background: #dcfce7;
            color: #166534;
        }
        .stock.low { background: #fef3c7; color: #92400e; }

        .btn-edit {
            display: inline-block;
            background: #f59e0b;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-edit:hover { background: #d97706; }

        .empty-row { text-align: center; color: #6b7280; padding: 30px !important; }
        .pagination-wrap { margin-top: 20px; }
    </style>

    <div class="page-head">
        <h1>Каталог комп'ютерної техніки</h1>
        <div class="lang-switch">
            <strong>Мова / Language:</strong>
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'uk', 'page' => null]) }}"
               class="pill {{ $lang === 'uk' ? 'active' : '' }}">UA</a>
            <a href="{{ request()->fullUrlWithQuery(['lang' => 'en', 'page' => null]) }}"
               class="pill {{ $lang === 'en' ? 'active' : '' }}">EN</a>
        </div>
    </div>

    <div class="toolbar">
        <form method="GET" action="{{ route('product.index') }}" class="search-form">
            <input type="hidden" name="lang" value="{{ $lang }}">
            @if ($filterId)
                <input type="hidden" name="filter" value="{{ $filterId }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Пошук...">
            <button type="submit" class="btn-primary">Шукати</button>
        </form>

        @can('manageProducts')
            <a href="{{ route('product.create') }}" class="btn-primary">+ Додати новий товар</a>
        @endcan
    </div>

    <div class="chips">
        <a href="{{ request()->fullUrlWithQuery(['filter' => null, 'page' => null]) }}"
           class="chip {{ $filterId ? '' : 'active' }}">Усі товари</a>
        @foreach ($filters as $filter)
            <a href="{{ request()->fullUrlWithQuery(['filter' => $filter->filter_id, 'page' => null]) }}"
               class="chip {{ (string) $filterId === (string) $filter->filter_id ? 'active' : '' }}">
                {{ $filter->filter_name }}
            </a>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="nice-table">
            <thead>
            <tr>
                <th>#</th>
                <th>Назва товару / Product Name</th>
                <th>Опис / Description</th>
                <th>Мітки</th>
                <th>Ціна</th>
                <th>Кількість</th>
                @can('manageProducts')
                    <th>Дії</th>
                @endcan
            </tr>
            </thead>
            <tbody>
            @forelse ($products as $i => $product)
                @php $trans = $product->getTranslation($lang); @endphp
                <tr>
                    <td class="col-num">{{ $products->firstItem() + $i }}</td>
                    <td class="col-name">
                        <a href="{{ route('product.show', $product) }}">{{ $trans?->name ?? '—' }}</a>
                    </td>
                    <td class="col-desc">{{ $trans?->description ?? '—' }}</td>
                    <td>
                        @forelse ($product->filters as $f)
                            <span class="badge">{{ $f->filter_name }}</span>
                        @empty
                            <span class="muted">—</span>
                        @endforelse
                    </td>
                    <td class="col-price">{{ number_format($product->price, 0, ',', ' ') }} грн</td>
                    <td>
                        <span class="stock {{ $product->quantity <= 5 ? 'low' : '' }}">{{ $product->quantity }}</span>
                    </td>
                    @can('manageProducts')
                        <td>
                            <a href="{{ route('product.edit', $product) }}" class="btn-edit">Редагувати</a>
                        </td>
                    @endcan
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row">Товарів не знайдено.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $products->links() }}
    </div>
@endsection
