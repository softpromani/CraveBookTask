<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class BookService
{
    public function __construct(
        private readonly BookCoverStorageService $coverStorage,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function createForAuthor(User $author, array $data, ?UploadedFile $coverFile = null): Book
    {
        $coverPath = $coverFile ? $this->coverStorage->store($coverFile) : ($data['cover_image'] ?? null);

        $book = $author->books()->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'cover_image' => $coverPath,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
        ]);

        return $book->load('author');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Book $book, array $data, ?UploadedFile $coverFile = null): Book
    {
        $coverPath = $book->cover_image;

        if ($coverFile) {
            $coverPath = $this->coverStorage->replace($book->cover_image, $coverFile);
        } elseif (! empty($data['remove_cover'])) {
            $this->coverStorage->delete($book->cover_image);
            $coverPath = null;
        }

        $book->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'cover_image' => $coverPath,
        ]);

        return $book->fresh('author');
    }

    public function delete(Book $book): void
    {
        $this->coverStorage->delete($book->cover_image);
        $book->delete();
    }
}
