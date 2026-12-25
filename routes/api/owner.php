<?php

// Owner-only routes (already behind auth:sanctum + role:owner). Owner: developer 2.
//
// Planned (see the API contract in the SRS):
//   categories : POST /categories, PUT|DELETE /categories/{category}
//   books      : POST /books, PUT|DELETE /books/{book}        (use InventoryService::adjustTotal for the quantity)
//   requests   : PUT /borrowing-requests/{id}/approve|reject|ship|receive
//   payments   : PUT /payments/{id}/confirm|revert
//   returns    : PUT /borrowing-request-items/{id}/confirm-return
//   reports    : GET /reports/borrowed-books, GET /reports/borrowing-requests
