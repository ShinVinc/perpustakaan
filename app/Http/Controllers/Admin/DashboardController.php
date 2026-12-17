<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->user()->isAdmin()) {
            return redirect()->route('catalog.index');
        }

        return view('admin.dashboard', [
            'setting' => Setting::current(),
            'bookCount' => Book::count(),
            'activeLoans' => Loan::active()->count(),
            'overdueLoans' => Loan::active()
                ->whereDate('due_at', '<', now()->toDateString())
                ->count(),
        ]);
    }

    public function updateFine(Request $request)
    {
        $data = $request->validate([
            'fine_per_day' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);

        Setting::current()->update($data);

        return back()->with('success', __('messages.fine_updated'));
    }
}
