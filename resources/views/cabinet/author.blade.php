@extends('layouts.app')

@section('title', 'Кабінет автора')

@section('content')
    <div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        <h1 style="margin-bottom: 16px;">Електронний кабінет автора</h1>

        <p style="margin-bottom: 16px;">
            <strong>Ваші публікації:</strong> {{ $ownBlogs->count() }} |
            <strong>Товарів у каталозі:</strong> {{ $totalProducts }}
        </p>

        <div style="margin-bottom: 20px;">
            <a href="{{ route('blog.create') }}" style="padding: 8px 14px; background: #005663; color: #fff; text-decoration: none; border-radius: 4px;">
                Створити новий запис
            </a>
        </div>

        @forelse ($ownBlogs as $blog)
            <div style="background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px 16px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
                <a href="{{ route('blog.show', $blog) }}" style="color: #0f172a; font-weight: 600; text-decoration: none;">
                    {{ $blog->title }}
                </a>
                <a href="{{ route('blog.edit', $blog) }}" style="color: #d97706; text-decoration: none;">
                    Редагувати
                </a>
            </div>
        @empty
            <p style="color: #64748b;">Ви ще не створили жодного запису.</p>
        @endforelse
    </div>
@endsection
