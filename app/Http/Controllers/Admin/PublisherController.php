<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    public function index()
    {
        $publishers = Publisher::withCount('books')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.publishers.index', compact('publishers'));
    }

    public function create()
    {
        return view('admin.publishers.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePublisher($request);

        Publisher::create($data);

        return redirect()->route('admin.publishers.index')
            ->with('success', __('messages.publisher_created'));
    }

    public function show(Publisher $publisher)
    {
        $publisher->load('books.category');

        return view('admin.publishers.show', compact('publisher'));
    }

    public function edit(Publisher $publisher)
    {
        return view('admin.publishers.edit', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher)
    {
        $data = $this->validatePublisher($request);

        $publisher->update($data);

        return redirect()->route('admin.publishers.index')
            ->with('success', __('messages.publisher_updated'));
    }

    public function destroy(Publisher $publisher)
    {
        if ($publisher->books()->exists()) {
            return back()->with('error', __('messages.publisher_in_use'));
        }

        $publisher->delete();

        return redirect()->route('admin.publishers.index')
            ->with('success', __('messages.publisher_deleted'));
    }

    private function validatePublisher(Request $request): array
    {
        return $request->validate([
            'name'    => ['required', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
