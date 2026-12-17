<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Setting;
use App\Support\Rupiah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LoanController extends Controller
{
    private const LOAN_DAYS = 7;

    public function store(Request $request, Book $book)
    {
        $user = $request->user();

        $alreadyBorrowed = Loan::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->active()
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', __('messages.already_borrowed'));
        }

        try {
            DB::transaction(function () use ($book, $user) {
                // Kunci baris buku agar dua peminjaman bersamaan tidak melebihi stok
                $lockedBook = Book::whereKey($book->id)->lockForUpdate()->firstOrFail();

                if ($lockedBook->stock < 1) {
                    throw new RuntimeException('out_of_stock');
                }

                $lockedBook->decrement('stock');

                Loan::create([
                    'user_id' => $user->id,
                    'book_id' => $lockedBook->id,
                    'borrowed_at' => now()->toDateString(),
                    'due_at' => now()->addDays(self::LOAN_DAYS)->toDateString(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', __('messages.out_of_stock'));
        }

        return back()->with('success', __('messages.loan_success', [
            'fine' => Rupiah::format(Setting::current()->fine_per_day),
        ]));
    }

    public function mine(Request $request)
    {
        $loans = $request->user()
            ->loans()
            ->with('book')
            ->latest('borrowed_at')
            ->paginate(10);

        $finePerDay = Setting::current()->fine_per_day;

        return view('loans.mine', compact('loans', 'finePerDay'));
    }
}
