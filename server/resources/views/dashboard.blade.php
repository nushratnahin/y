@extends('layout.main')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Books</h5>
                        <h2 class="mb-0">{{ $totalBooks }}</h2>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Total Students</h5>
                        <h2 class="mb-0">{{ $totalStudents }}</h2>
                    </div>
                    <i class="fas fa-users fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Issued Books</h5>
                        <h2 class="mb-0">{{ $issuedBooks }}</h2>
                    </div>
                    <i class="fas fa-book-open fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Overdue Books</h5>
                        <h2 class="mb-0">{{ $overdueBooks }}</h2>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Recent Issues</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Student</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Issue::with(['book', 'student'])->latest()->take(5)->get() as $issue)
                        <tr>
                            <td>{{ $issue->book->title }}</td>
                            <td>{{ $issue->student->name }}</td>
                            <td>{{ $issue->issue_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-{{ $issue->due_date->isPast() ? 'danger' : 'warning' }}">
                                    {{ $issue->due_date->format('d/m/Y') }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('issue.book') }}" class="btn btn-primary">
                        <i class="fas fa-book"></i> Issue a Book
                    </a>
                    <a href="{{ route('return.book') }}" class="btn btn-success">
                        <i class="fas fa-undo"></i> Return a Book
                    </a>
                    <a href="{{ route('books.create') }}" class="btn btn-info">
                        <i class="fas fa-plus"></i> Add New Book
                    </a>
                    <a href="{{ route('students.create') }}" class="btn btn-warning">
                        <i class="fas fa-user-plus"></i> Add New Student
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection