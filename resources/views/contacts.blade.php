@extends('layouts.app')

@section('title', 'Контакти')

@section('content')
    <style>
        .contacts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-top: 20px;
        }
        .contact-card {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 20px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            transition: box-shadow .2s, transform .2s;
        }
        .contact-card:hover {
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
            transform: translateY(-2px);
        }
        .contact-card__icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .contact-card__label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .contact-card__value {
            font-size: 16px;
            font-weight: 700;
            color: #111;
        }
        .contact-card__value a {
            color: inherit;
            text-decoration: none;
        }
        .contact-card__value a:hover {
            color: #2563eb;
        }
    </style>

    <h1>Контакти</h1>
    <p style="color:#6b7280;">Зв'яжіться з нами будь-яким зручним способом.</p>

    <div class="contacts-grid">
        <div class="contact-card">
            <div class="contact-card__icon">👤</div>
            <div>
                <div class="contact-card__label">Ім'я та прізвище</div>
                <div class="contact-card__value">Марочко Єгор</div>
            </div>
        </div>

        <div class="contact-card">
            <div class="contact-card__icon">📞</div>
            <div>
                <div class="contact-card__label">Телефон</div>
                <div class="contact-card__value">
                    <a href="tel:+380000000000">+380 99 163 21 24</a>
                </div>
            </div>
        </div>

        <div class="contact-card">
            <div class="contact-card__icon">📍</div>
            <div>
                <div class="contact-card__label">Адреса</div>
                <div class="contact-card__value">вулиця Політехнічна, 7</div>
            </div>
        </div>
    </div>
@endsection
