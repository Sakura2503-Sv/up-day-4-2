@extends('layouts.app')

@section('title', 'Главная — Портал «Конференции.РФ»')

@section('content')
    <!-- Hero-блок -->
    <div class="p-5 mb-4 bg-primary text-white rounded-3 shadow">
        <div class="container py-3">
            <h1 class="display-5 fw-bold">Добро пожаловать на портал «Конференции.РФ»</h1>
            <p class="col-md-9 fs-5 mb-4">Бронирование помещений для проведения Всероссийских конференций: аудитории, коворкинги, кинозалы.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">Забронировать помещение</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">Перейти в личный кабинет</a>
            @endguest
        </div>
    </div>

    <!-- Каталог помещений -->
    <h2 class="mb-4">Каталог помещений</h2>

    @if ($rooms->isEmpty())
        <div class="alert alert-info">Помещения пока не добавлены.</div>
    @else
        <div class="row g-4">
            @foreach ($rooms as $room)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm card-room">
                        <div class="card-body d-flex flex-column">
                            <span class="badge align-self-start mb-2
                                @if($room->type == 'Аудитория') bg-info
                                @elseif($room->type == 'Коворкинг') bg-success
                                @else bg-warning text-dark @endif">
                                {{ $room->type }}
                            </span>
                            <h5 class="card-title">{{ $room->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ $room->description }}</p>
                            <p class="mb-1"><strong>Вместимость:</strong> {{ $room->capacity }} чел.</p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <strong class="text-primary">{{ number_format($room->price_per_hour, 0, ',', ' ') }} ₽/час</strong>
                                @auth
                                    <a href="{{ route('bookings.create', $room->id) }}" class="btn btn-sm btn-primary">Забронировать</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary">Войдите для бронирования</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection