@extends('layouts.app')

@section('title', 'Кабінет адміністратора')

@section('content')
    <div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        <h1 style="margin-bottom: 16px;">Електронний кабінет адміністратора</h1>

        <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
            <p><strong>Записів блогу:</strong> {{ $totalBlogs }}</p>
            <p><strong>Товарів у каталозі:</strong> {{ $totalProducts }}</p>
            <p><strong>Авторів:</strong> {{ $authorsCount }}</p>
            <p><strong>Усього користувачів:</strong> {{ $usersCount }}</p>
        </div>

        <div style="display: flex; gap: 14px; flex-wrap: wrap;">
            <a href="{{ route('product.admin') }}" style="padding: 8px 14px; background: #0f172a; color: #fff; text-decoration: none; border-radius: 4px;">
                Керування товарами
            </a>
            <a href="{{ route('blog.admin') }}" style="padding: 8px 14px; background: #005663; color: #fff; text-decoration: none; border-radius: 4px;">
                Керування блогом
            </a>
            <a href="{{ route('users.index') }}" style="padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 4px;">
                Керування користувачами
            </a>
        </div>
    </div>
@endsection
