<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Services\PixelVaultClient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function __construct(private PixelVaultClient $pixelVault) {}

    public function index(Request $request)
    {
        $books = Book::with(['category', 'publisher'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->toString();
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('author', 'like', "%{$keyword}%")
                        ->orWhere('isbn', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create()
    {
        return view('admin.books.create', $this->formData());
    }

    public function store(Request $request)
    {
        $data = $this->validateBook($request);

        Book::create($data);

        return redirect()->route('admin.books.index')
            ->with('success', __('messages.book_created'));
    }

    public function show(Book $book)
    {
        $book->load(['category', 'publisher', 'loans.user']);

        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', array_merge(['book' => $book], $this->formData()));
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request, $book);

        $book->update($data);

        return redirect()->route('admin.books.index')
            ->with('success', __('messages.book_updated'));
    }

    public function destroy(Book $book)
    {
        if ($book->activeLoans()->exists()) {
            return back()->with('error', __('messages.book_in_use'));
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', __('messages.book_deleted'));
    }

    private function validateBook(Request $request, ?Book $book = null): array
    {
        $isbnRule = Rule::unique('books', 'isbn');
        if ($book) {
            $isbnRule->ignore($book->id);
        }

        $data = $request->validate([
            'isbn' => ['required', 'string', 'max:20', $isbnRule],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'publisher_id' => ['required', 'exists:publishers,id'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.date('Y')],
            'stock' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'cover_url' => ['nullable', 'url', 'max:500'],
            'cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,avif,svg', 'max:5120'],
        ]);

        if ($request->hasFile('cover')) {
            $data['cover_url'] = $this->pixelVault->upload($request->file('cover'));
        }

        unset($data['cover']);

        return $data;
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'publishers' => Publisher::orderBy('name')->get(),
        ];
    }
}
