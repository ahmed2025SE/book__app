<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Book::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $data = $request->validate([
            

             'title' => 'required|string',
        'publish_year' => 'nullable',
        'price' => 'required',
        'isbn' => 'required|integer',
        'category_id' => 'required|integer',
           
        ]);
    
        $book = Book::create($data);
        return response()->json($book, 201);
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $book = Book::find($id);
   
          return  $book;
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $book = Book::find($id);

        $data = $request->validate([
           
            'title' => ['nullable'],
            'publish_year' => ['nullable'],
            'price' => ['nullable'],
            'isbn' => ['nullable'],
             'category_id' => ['nullable'],

            
        ]);

        $book->update($data);

        return response()->json($book);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $book = Book::find($id);
        $book->delete();

        return response()->json(['message' => 'book deleted successfully']);
    }
}
