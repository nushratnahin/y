<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Student;
use App\Models\Issue;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IssueController extends Controller
{
    public function issueBook()
    {
        $books = Book::where('available_quantity', '>', 0)->get();
        $students = Student::all();
        return view('issue.issue_book', compact('books', 'students'));
    }

    public function storeIssue(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'due_date' => 'required|date|after:today',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        
        if (!$book->isAvailable()) {
            return back()->with('error', 'Book is not available.');
        }

        $student = Student::findOrFail($validated['student_id']);
        
        if ($student->hasOverdueBooks()) {
            return back()->with('error', 'Student has overdue books.');
        }

        if ($student->getCurrentIssuesCount() >= 3) {
            return back()->with('error', 'Student has reached maximum book limit.');
        }

        $issue = Issue::create([
            'book_id' => $validated['book_id'],
            'student_id' => $validated['student_id'],
            'issue_date' => Carbon::today(),
            'due_date' => $validated['due_date'],
            'status' => 'issued'
        ]);

        $book->decreaseQuantity();

        return redirect()->route('dashboard')
            ->with('success', 'Book issued successfully.');
    }

    public function returnBook()
    {
        $issues = Issue::with(['book', 'student'])
            ->where('status', 'issued')
            ->get();
        return view('issue.return_book', compact('issues'));
    }

    public function storeReturn(Request $request, Issue $issue)
    {
        $issue->update([
            'return_date' => Carbon::today(),
            'status' => 'returned'
        ]);

        $issue->calculateFine();
        $issue->book->increaseQuantity();

        return redirect()->route('dashboard')
            ->with('success', 'Book returned successfully. Fine: ' . $issue->fine_amount . ' TK');
    }
}