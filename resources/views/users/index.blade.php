@extends('layouts.app')

@section('title', 'Користувачі системи')

@section('content')
    <div style="max-width: 1100px; margin: 0 auto; padding: 20px;">
        <h1 style="margin-bottom: 20px;">Користувачі системи</h1>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; background: #fff;">
                <thead>
                <tr style="background: #f1f5f9; text-align: left;">
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">#</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">Ім’я</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">Email</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">Ролі</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">Зареєстровано</th>
                    <th style="padding: 10px; border-bottom: 2px solid #cbd5e1;">Дії</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $i => $user)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px;">{{ $users->firstItem() + $i }}</td>
                        <td style="padding: 10px; font-weight: 600;">{{ $user->name }}</td>
                        <td style="padding: 10px;">{{ $user->email }}</td>
                        <td style="padding: 10px;">{{ $user->getRoleNames()->implode(', ') ?: '—' }}</td>
                        <td style="padding: 10px;">{{ $user->created_at ? $user->created_at->format('d.m.Y H:i') : '—' }}</td>
                        <td style="padding: 10px; display: flex; gap: 10px; align-items: center;">
                            @can('update', $user)
                                <a href="{{ route('users.edit', $user) }}" style="color: #2563eb; text-decoration: none;">
                                    Редагувати
                                </a>
                            @endcan

                            @can('delete', $user)
                                <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Видалити користувача?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #ef4444; color: #fff; border: none; padding: 4px 10px; border-radius: 4px; cursor: pointer;">
                                        Видалити
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 16px; text-align: center; color: #64748b;">Користувачів немає.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
