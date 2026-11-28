@extends('layouts.app')

@section('title', 'Редагування користувача')

@section('content')
    <div style="max-width: 700px; margin: 0 auto; padding: 20px;">
        <h1 style="margin-bottom: 20px;">Редагування користувача: {{ $user->name }}</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px;">
                @foreach ($errors->all() as $error)
                    <p style="margin: 4px 0;">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', $user) }}" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 14px;">
                <label for="name" style="display: block; font-weight: 600; margin-bottom: 6px;">Ім’я</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 14px;">
                <label for="email" style="display: block; font-weight: 600; margin-bottom: 6px;">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
            </div>

            <div style="margin-bottom: 16px;">
                <h3 style="margin-bottom: 8px;">Ролі користувача</h3>
                @foreach ($roles as $role)
                    <label style="display: inline-flex; align-items: center; gap: 6px; margin-right: 16px;">
                        <input
                            type="checkbox"
                            name="roles[]"
                            value="{{ $role }}"
                            @checked(in_array($role, old('roles', $selected), true))
                        >
                        <span>{{ $role }}</span>
                    </label>
                @endforeach
            </div>

            <div style="display: flex; gap: 12px; align-items: center;">
                <button type="submit" style="background: #2563eb; color: #fff; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">
                    Зберегти
                </button>
                <a href="{{ route('users.index') }}" style="color: #475569; text-decoration: none;">
                    Скасувати
                </a>
            </div>
        </form>
    </div>
@endsection
