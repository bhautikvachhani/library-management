<?php

namespace App\Listeners;

use App\Events\BookBorrowed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendBorrowingNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(BookBorrowed $event)
    {
        $borrowing = $event->borrowing;
        
        Log::info('Book borrowed notification', [
            'user' => $borrowing->user->name,
            'book' => $borrowing->book->title,
            'due_date' => $borrowing->due_date->format('Y-m-d')
        ]);
        
        // Simulate sending email notification
        // In a real application, you would send an actual email here
    }
}