@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h4>{{ $student->name }}</h4>
                <p><strong>Email:</strong> {{ $student->email }}</p>
                <p><strong>Age:</strong> {{ $student->age }}</p>

                <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-secondary">Edit Student</a>
                <a href="{{ route('students.index') }}" class="btn btn-sm btn-outline-primary">Back</a>
            </div>
        </div>

        {{-- Student Card section --}}
        <div class="card">
            <div class="card-body">
                <h5>Student Card</h5>

                @if($student->studentCard)
                <p><strong>Card Number:</strong> {{ $student->studentCard->card_number }}</p>
                <p><strong>Issue Date:</strong> {{ $student->created_at->format('Y-m-d') }}</p>

                <a href="{{ route('students.card.edit', $student) }}" class="btn btn-sm btn-outline-primary">Edit Card</a>

                <form action="{{ route('students.card.destroy', $student) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete card?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete Card</button>
                </form>

                @else
                <p>No card for this student yet.</p>
                <a href="{{ route('students.card.create', $student) }}" class="btn btn-sm btn-primary">Create Student Card</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection