<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookController extends Controller
{
   public function index(Request $request)
{
    $query = Book::with('category')->orderBy('id','asc');

    if($request->filled('id')){
        $query->where('id', $request->id);
    }

    if($request->filled('search')){
        $query->where(function($q) use($request){
            $q->where('title','like','%'.$request->search.'%')
              ->orWhere('author','like','%'.$request->search.'%');
        });
    }

    if($request->filled('category_id')){
        $query->where('category_id',$request->category_id);
    }

    if($request->filled('is_promo')){
        $query->where('is_promo',1);
    }

    $books = $query->paginate(10);

    $categories = Category::all();

    return view('admin.books.index', compact('books','categories'));
}


    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_promo'    => 'nullable|boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $slug = Str::slug($request->title);
            $filename = $slug . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $validated['cover_image'] = $filename;
        }

        Book::create($validated);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_promo'    => 'nullable|boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            // hapus gambar lama jika ada
            if ($book->cover_image && file_exists(public_path($book->cover_image))) {
                unlink(public_path($book->cover_image));
            }

            $file = $request->file('cover_image');
            $slug = Str::slug($request->title);
            $filename = $slug . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $validated['cover_image'] =  $filename;
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_image && file_exists(public_path($book->cover_image))) {
            unlink(public_path($book->cover_image));
        }
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus');
    }
}
