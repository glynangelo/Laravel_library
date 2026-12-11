<?php

namespace App\Models;

use Database\Factories\BorrowingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['book_id', 'borrower_name', 'id_number', 'borrowed_at', 'due_date', 'returned_at'])]
class Borrowing extends Model
{
    /** @use HasFactory<BorrowingFactory> */
    use HasFactory;

    /**
     * The book that this borrowing belongs to.
     *
     * @return BelongsTo<Book, $this>
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_date' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    /**
     * The calculated status of the borrowing.
     *
     * A borrowing is overdue when it has not been returned and its due date
     * has already passed.
     */
    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->returned_at !== null) {
                return 'Returned';
            }

            if ($this->due_date !== null && $this->due_date->isBefore(today())) {
                return 'Overdue';
            }

            return 'Borrowed';
        });
    }
}
