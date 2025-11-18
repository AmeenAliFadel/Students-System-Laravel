@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h4>Edit Card for: {{ $student->name }}</h4>

        <form action="{{ route('students.card.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input name="card_number" value="{{ old('card_number', $card->card_number) }}" class="form-control @error('card_number') is-invalid @enderror">
                @error('card_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Issue Date</label>
                <input name="issue_date" type="date" value="{{ old('issue_date', $card->issue_date) }}" class="form-control @error('issue_date') is-invalid @enderror">
                @error('issue_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary">Update Card</button>
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection