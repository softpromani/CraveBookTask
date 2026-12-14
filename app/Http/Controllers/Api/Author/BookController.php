<?php

namespace App\Http\Controllers\Api\Author;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class BookController extends Controller
{
    public function __construct(
        private readonly BookService $bookService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $books = $request->user()
            ->books()
            ->with('author')
            ->latest()
            ->get();

        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = $this->bookService->createForAuthor(
            $request->user(),
            $request->validated(),
            $request->file('cover_image')
        );

        return response()->json([
            'message' => 'Book created successfully.',
            'book' => new BookResource($book),
        ], 201);
    }

    public function show(Request $request, Book $book): BookResource
    {
        abort_if($book->author_id !== $request->user()->id, 403, 'You do not own this book.');

        return new BookResource($book->load('author'));
    }

    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $updated = $this->bookService->update(
            $book,
            $request->validated(),
            $request->file('cover_image')
        );

        return response()->json([
            'message' => 'Book updated successfully.',
            'book' => new BookResource($updated),
        ]);
    }

    public function destroy(Book $book): JsonResponse
    {
        Gate::authorize('delete', $book);

        $this->bookService->delete($book);

        return response()->json([
            'message' => 'Book deleted successfully.',
        ]);
    }
}
