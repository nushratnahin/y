@extends('layout.main')

@section('title', 'Return Book')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Return Book</h5>
    </div>
    <div class="card-body">
        @if($issues->isEmpty())
            <div class="alert alert-info">
                No books are currently issued.
            </div>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Student</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($issues as $issue)
                    <tr>
                        <td>{{ $issue->book->title }}</td>
                        <td>{{ $issue->student->name }} ({{ $issue->student->student_id }})</td>
                        <td>{{ $issue->issue_date->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $issue->due_date->isPast() ? 'danger' : 'warning' }}">
                                {{ $issue->due_date->format('d/m/Y') }}
                            </span>
                        </td>
                        <td>
                            @if($issue->due_date->isPast())
                                <span class="badge bg-danger">Overdue</span>
                            @else
                                <span class="badge bg-success">On Time</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('return.store', $issue) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success" 
                                        onclick="return confirm('Confirm return?')">
                                    <i class="fas fa-undo"></i> Return
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection