@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<h2 class="mb-4">Панель администратора</h2>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h4 class="mb-0">Все заявки на бронирование</h4>
    </div>
    <div class="card-body">
        @if ($bookings->isEmpty())
            <p class="text-muted">Заявок пока нет.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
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
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->user->full_name }}<br><small class="text-muted">{{ $booking->user->login }}</small></td>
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
                                    <form method="POST" action="{{ route('admin.updateStatus', $booking->id) }}" class="d-inline">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                            <option value="Новая" {{ $booking->status == 'Новая' ? 'selected' : '' }}>Новая</option>
                                            <option value="Мероприятие назначено" {{ $booking->status == 'Мероприятие назначено' ? 'selected' : '' }}>Мероприятие назначено</option>
                                            <option value="Мероприятие завершено" {{ $booking->status == 'Мероприятие завершено' ? 'selected' : '' }}>Мероприятие завершено</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection