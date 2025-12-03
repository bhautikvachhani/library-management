<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Events\BookBorrowed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/books/{id}/borrow",
     *     summary="Borrow a book",
     *     tags={"Borrowings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Book ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Book borrowed successfully"
     *     )
     * )
     */
    public function borrowBook(Request $request, $bookId)
    {
        $book = Book::findOrFail($bookId);
        
        if (!$book->isAvailable()) {
            return response()->json(['message' => 'Book is not available'], 400);
        }

        $existingBorrowing = Borrowing::where('user_id', $request->user()->id)
            ->where('book_id', $bookId)
            ->where('status', 'borrowed')
            ->first();

        if ($existingBorrowing) {
            return response()->json(['message' => 'You have already borrowed this book'], 400);
        }

        $borrowing = Borrowing::create([
            'user_id' => $request->user()->id,
            'book_id' => $bookId,
            'borrowed_at' => Carbon::now(),
            'due_date' => Carbon::now()->addDays(14),
            'status' => 'borrowed'
        ]);

        $book->decrement('available_copies');

        event(new BookBorrowed($borrowing));

        return response()->json($borrowing->load(['book', 'user']), 201);
    }

    /**
     * @OA\Post(
     *     path="/api/borrowings/{id}/return",
     *     summary="Return a borrowed book",
     *     tags={"Borrowings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Borrowing ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Book returned successfully"
     *     )
     * )
     */
    public function returnBook(Request $request, $borrowingId)
    {
        $borrowing = Borrowing::where('id', $borrowingId)
            ->where('user_id', $request->user()->id)
            ->where('status', 'borrowed')
            ->firstOrFail();

        $borrowing->update([
            'returned_at' => Carbon::now(),
            'status' => 'returned'
        ]);

        $borrowing->book->increment('available_copies');

        return response()->json($borrowing->load(['book', 'user']));
    }

    /**
     * @OA\Get(
     *     path="/api/my-borrowings",
     *     summary="Get user's borrowing history",
     *     tags={"Borrowings"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Borrowing history retrieved successfully"
     *     )
     * )
     */
    public function myBorrowings(Request $request)
    {
        $borrowings = Borrowing::where('user_id', $request->user()->id)
            ->with(['book'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($borrowings);
    }
}