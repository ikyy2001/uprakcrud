<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET /books
    public function index()
    {
        $books = Book::latest()->get();
        return view('books.index', compact('books'));
    }

    // GET /books/create
    public function create()
    {
        return view('books.create');
    }

    // POST /books
    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required',
            'penulis' => 'required',
        ]);

        Book::create([
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'penerbit'     => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'deskripsi'    => $request->deskripsi,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // GET /books/{book}/edit
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // PUT /books/{book}
    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul'   => 'required',
            'penulis' => 'required',
        ]);

        $book->update([
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'penerbit'     => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'deskripsi'    => $request->deskripsi,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // DELETE /books/{book}
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
