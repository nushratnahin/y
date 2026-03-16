@extends('layout.main')

@section('title', 'Student Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Student Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <th>Student ID:</th>
                        <td>{{ $student->student_id }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <th>Department:</th>
                        <td>{{ $student->department }}</td>
                    </tr>
                    <tr>
                        <th>Session:</th>
                        <td>{{ $student->session ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td>{{ $student->phone ?? 'N/A' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Issue History</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($issues as $issue)
                        <tr>
                            <td>{{ $issue->book->title }}</td>
                            <td>{{ $issue->issue_date->format('d/m/Y') }}</td>
                            <td>{{ $issue->due_date->format('d/m/Y') }}</td>
                            <td>{{ $issue->return_date ? $issue->return_date->format('d/m/Y') : 'Not Returned' }}</td>
                            <td>
                                <span class="badge bg-{{ $issue->status == 'returned' ? 'success' : ($issue->due_date->isPast() ? 'danger' : 'warning') }}">
                                    {{ ucfirst($issue->status) }}
                                </span>
                            </td>
                            <td>{{ $issue->fine_amount > 0 ? $issue->fine_amount . ' TK' : 'No Fine' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection