<?php

namespace App\Notifications;

use App\Models\Book;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewBookPublishedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Book $book)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $publisher = method_exists($this->book, 'publisherLabel')
            ? $this->book->publisherLabel()
            : $this->book->publisher;

        return [
            'type' => 'new_book',
            'icon' => 'fa-book-open',
            'book_id' => $this->book->id,
            'title' => $this->book->title,
            'subject_code' => $this->book->subject_code,
            'publisher' => $publisher,
            'semester' => $this->book->semester,
            'department_id' => $this->book->department_id,
            'message' => "আপনার বিভাগের {$this->book->semester}ম পর্বের নতুন বই \"{$this->book->title}\" ({$publisher}) যোগ হয়েছে।",
            'url' => route('books.show', $this->book),
        ];
    }
}
