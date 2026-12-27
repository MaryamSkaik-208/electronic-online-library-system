<?php
/** Entity class: one borrowing operation. */
class Loan
{
    public function __construct(
        public int $id,
        public string $bookTitle,
        public string $borrowDate,
        public string $dueDate,
        public ?string $returnDate
    ) {
    }

    public function isActive(): bool
    {
        return $this->returnDate === null;
    }
}
