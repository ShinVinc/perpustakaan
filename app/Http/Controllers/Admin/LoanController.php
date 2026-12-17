<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $loans = Loan::with(['user', 'book'])
            ->when($status === 'active', fn ($q) => $q->whereNull('returned_at'))
            ->when($status === 'returned', fn ($q) => $q->whereNotNull('returned_at'))
            ->when($status === 'overdue', fn ($q) => $q->whereNull('returned_at')
                ->whereDate('due_at', '<', now()->toDateString()))
            ->latest('borrowed_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.loans.index', compact('loans', 'status'));
    }

    public function returnBook(Loan $loan)
    {
        if ($loan->returned_at) {
            return back()->with('error', __('messages.already_returned'));
        }

        DB::transaction(function () use ($loan) {
            $loan->update(['returned_at' => now()]);
            Book::whereKey($loan->book_id)->increment('stock');
        });

        return back()->with('success', __('messages.return_success'));
    }
}
