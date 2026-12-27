<?php
/** Entity class: one book in the catalogue. */
class Book
{
    public function __construct(
        public int $id,
        public string $title,
        public string $author,
        public int $availableCopies
    ) {
    }

    public function isAvailable(): bool
    {
        return $this->availableCopies > 0;
    }
}
