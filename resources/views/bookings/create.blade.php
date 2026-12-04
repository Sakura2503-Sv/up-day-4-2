@extends('layouts.app')

@section('title', 'Оформление бронирования')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Бронирование помещения</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Помещение:</strong> {{ $room->name }}<br>
                    <strong>Тип:</strong> {{ $room->type }}<br>
                    <strong>Вместимость:</strong> {{ $room->capacity }} чел.<br>
                    <strong>Стоимость:</strong> {{ number_format($room->price_per_hour, 0, ',', ' ') }} ₽/час
                </div>

                <form method="POST" action="{{ route('bookings.store', $room->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="start_time" class="form-label">Дата и время начала конференции</label>
                        <input type="datetime-local" class="form-control @error('start_time') is-invalid @enderror" 
                               id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Способ оплаты</label>
                        <select class="form-select @error('payment_method') is-invalid @enderror" 
                                id="payment_method" name="payment_method" required>
                            <option value="">-- Выберите способ оплаты --</option>
                            <option value="Наличные" {{ old('payment_method') == 'Наличные' ? 'selected' : '' }}>Наличные</option>
                            <option value="Карта" {{ old('payment_method') == 'Карта' ? 'selected' : '' }}>Карта</option>
                            <option value="Безналичный расчет" {{ old('payment_method') == 'Безналичный расчет' ? 'selected' : '' }}>Безналичный расчет</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection