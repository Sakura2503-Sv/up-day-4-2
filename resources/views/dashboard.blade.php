@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<h2 class="mb-4">Личный кабинет</h2>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h4 class="mb-0">Мои бронирования</h4>
    </div>
    <div class="card-body">
        @if ($bookings->isEmpty())
            <p class="text-muted">У вас пока нет бронирований.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Помещение</th>
                            <th>Дата и время</th>
                            <th>Оплата</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td>{{ $booking->room->name }}</td>
                                <td>{{ \Carbon\Carbon::parse($booking->start_time)->format('d.m.Y H:i') }}</td>
                                <td>{{ $booking->payment_method }}</td>
                                <td>
                                    <span class="badge 
                                        @if($booking->status == 'Новая') bg-secondary
                                        @elseif($booking->status == 'Мероприятие назначено') bg-primary
                                        @else bg-success @endif">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td>
                                    @if ($booking->status == 'Мероприятие завершено')
                                        <a href="{{ route('reviews.create', $booking->id) }}" class="btn btn-sm btn-outline-primary">Оставить отзыв</a>
                                    @else
                                        <span class="text-muted small">Отзыв после завершения</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Мои отзывы</h4>
    </div>
    <div class="card-body">
        @if ($reviews->isEmpty())
            <p class="text-muted">Вы еще не оставляли отзывов.</p>
        @else
            @foreach ($reviews as $review)
                <div class="border-bottom pb-3 mb-3">
                    <p class="mb-1">{{ $review->text }}</p>
                    <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection