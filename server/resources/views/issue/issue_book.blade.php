@extends('layout.main')

@section('title', 'Issue Book')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Issue Book to Student</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('issue.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="book_id" class="form-label">Select Book *</label>
                <select class="form-control @error('book_id') is-invalid @enderror" 
                        id="book_id" name="book_id" required>
                    <option value="">Choose a book...</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} by {{ $book->author }} (Available: {{ $book->available_quantity }})
                        </option>
                    @endforeach
                </select>
                @error('book_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="student_id" class="form-label">Select Student *</label>
                <select class="form-control @error('student_id') is-invalid @enderror" 
                        id="student_id" name="student_id" required>
                    <option value="">Choose a student...</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->name }} (ID: {{ $student->student_id }})
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="due_date" class="form-label">Due Date *</label>
                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                       id="due_date" name="due_date" 
                       value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}" 
                       min="{{ now()->addDay()->format('Y-m-d') }}" required>
                <small class="text-muted">Default return period: 14 days</small>
                @error('due_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Issue Book</button>
            </div>
        </form>
    </div>
</div>
@endsection