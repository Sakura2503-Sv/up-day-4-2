@extends('layouts.app')

@section('title', 'Оставить отзыв')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Отзыв о бронировании</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Помещение:</strong> {{ $booking->room->name }}
                </div>

                <form method="POST" action="{{ route('reviews.store', $booking->id) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="text" class="form-label">Ваш отзыв</label>
                        <textarea class="form-control @error('text') is-invalid @enderror" 
                                  id="text" name="text" rows="5" required>{{ old('text') }}</textarea>
                        @error('text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Минимум 10 символов</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Отправить отзыв</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection