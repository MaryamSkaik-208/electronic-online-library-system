<?php
/** Entity class: one library user (member or librarian). */
class User
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $role
    ) {
    }

    public function isLibrarian(): bool
    {
        return $this->role === 'librarian';
    }
}
