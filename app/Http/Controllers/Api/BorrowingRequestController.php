<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListBorrowingRequestsRequest;
use App\Http\Requests\StoreBorrowingRequestRequest;
use App\Http\Resources\BorrowingRequestResource;
use App\Services\BorrowingRequestService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BorrowingRequestController extends Controller
{
    public function __construct(private readonly BorrowingRequestService $requests) {}

    /**
     * GET /api/borrowing-requests?status=&scope=active|archive&from=&to=&page=&per_page=
     * Borrower: his own requests. Owner: everybody's (plus ?user_id=).
     */
    public function index(ListBorrowingRequestsRequest $request): JsonResponse
    {
        return ApiResponse::paginated(
            $this->requests->paginate($request->user(), $request->validated()),
            BorrowingRequestResource::class,
        );
    }

    /** GET /api/borrowing-requests/{id}  (somebody else's request answers 404, as if it did not exist) */
    public function show(Request $request, int $id): JsonResponse
    {
        $found = $this->requests->find($request->user(), $id);

        if ($found === null) {
            return ApiResponse::error(__('messages.borrowing_request_not_found'), 404);
        }

        return ApiResponse::success(new BorrowingRequestResource($found));
    }

    /** POST /api/borrowing-requests  (borrower only) */
    public function store(StoreBorrowingRequestRequest $request): JsonResponse
    {
        $created = $this->requests->create($request->user(), $request->validated());

        return ApiResponse::created(new BorrowingRequestResource($created), __('messages.borrowing_request_created'));
    }
}
