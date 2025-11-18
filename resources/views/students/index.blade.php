@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h4>Students</h4>

        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Age</th>
                    <th>Card</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->age }}</td>
                    <td>
                        @if($student->studentCard)
                        <span class="badge bg-success">Has Card</span>
                        @else
                        <span class="badge bg-secondary">No Card</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-primary">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                        <form action="{{ route('students.destroy', $student) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete student?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">No students yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $students->links() }}
    </div>
</div>
@endsection