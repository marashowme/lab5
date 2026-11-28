@extends('layouts.app')

@section('title', 'Особистий кабінет')

@section('content')
    @php
        $user = auth()->user();
        $roles = $user->getRoleNames();
        $initials = mb_strtoupper(mb_substr($user->name, 0, 1));
    @endphp

    <style>
        .cabinet-head {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 28px;
        }
        .cabinet-avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            color: #fff;
            font-size: 28px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .cabinet-head h1 { margin: 0; font-size: 26px; }
        .cabinet-email { color: #6b7280; margin-top: 4px; }
        .cabinet-roles { margin-top: 8px; }
        .cabinet-badge {
            display: inline-block;
            background: #e0e7ff;
            color: #3730a3;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            margin-right: 6px;
        }
        .cabinet-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
        }
        .cabinet-card {
            display: block;
            padding: 20px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            text-decoration: none;
            color: #111;
            transition: box-shadow .2s, transform .2s;
        }
        .cabinet-card:hover {
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
            transform: translateY(-2px);
        }
        .cabinet-card__icon { font-size: 26px; margin-bottom: 8px; }
        .cabinet-card__title { font-weight: 700; font-size: 16px; }
        .cabinet-card__text { color: #6b7280; font-size: 13px; margin-top: 4px; }
    </style>

    <div class="cabinet-head">
        <div class="cabinet-avatar">{{ $initials }}</div>
        <div>
            <h1>{{ $user->name }}</h1>
            <div class="cabinet-email">{{ $user->email }}</div>
            <div class="cabinet-roles">
                @forelse ($roles as $role)
                    <span class="cabinet-badge">{{ $role }}</span>
                @empty
                    <span class="cabinet-badge">користувач</span>
                @endforelse
            </div>
        </div>
    </div>

    <div class="cabinet-grid">
        <a href="{{ route('profile.edit') }}" class="cabinet-card">
            <div class="cabinet-card__icon">👤</div>
            <div class="cabinet-card__title">Мій профіль</div>
            <div class="cabinet-card__text">Ім'я, email, пароль</div>
        </a>

        @can('manage products')
            <a href="{{ route('product.admin') }}" class="cabinet-card">
                <div class="cabinet-card__icon">🖥️</div>
                <div class="cabinet-card__title">Товари (адмін)</div>
                <div class="cabinet-card__text">Керування каталогом</div>
            </a>
        @endcan

        @can('manage blog')
            <a href="{{ route('blog.admin') }}" class="cabinet-card">
                <div class="cabinet-card__icon">📕</div>
                <div class="cabinet-card__title">Блог (адмін)</div>
                <div class="cabinet-card__text">Керування записами</div>
            </a>
        @endcan

        @role('admin')
        <a href="{{ route('users.index') }}" class="cabinet-card">
            <div class="cabinet-card__icon">👥</div>
            <div class="cabinet-card__title">Користувачі</div>
            <div class="cabinet-card__text">Список користувачів системи</div>
        </a>
        @endrole
    </div>
@endsection
