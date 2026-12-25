<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Catalog;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListBooksRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Services\BookCatalogService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BookController extends Controller
{
    public function __construct(private readonly BookCatalogService $catalog) {}

    /**
     * GET /api/books?search=&category_id=&author=&available=&sort=&page=&per_page=
     */
    public function index(ListBooksRequest $request): JsonResponse
    {
        $books = $this->catalog->search($request->validated(), $request->user());

        return ApiResponse::paginated($books, BookResource::class);
    }

    /**
     * GET /api/books/{book}
     * A soft-deleted or unknown book gives 404 (route model binding).
     */
    public function show(Request $request, Book $book): JsonResponse
    {
        return ApiResponse::success(
            new BookResource($this->catalog->details($book, $request->user()))
        );
    }
}
