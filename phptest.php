<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once 'Book.php';

final class phptest extends TestCase{
    private array $books;
    protected function setUp(): void
    {     
        $this->books = [
            1 => new Book("The Great Gatsby", "F. Scott Fitzgerald"),
            2 => new Book("1984", "George Orwell"),
            3 => new Book("Pride and Prejudice", "Jane Austen"),
        ];
    }
    public function testBookTitle(): void{
        $this->assertSame('The Great Gatsby', $this->books[1]->title);
        $this->assertSame('1984', $this->books[2]->title);
        $this->assertSame('Pride and Prejudice', $this->books[3]->title);
    }
    public function testBookAuthor(): void{
        $this->assertSame('F. Scott Fitzgerald', $this->books[1]->author);
        $this->assertSame('George Orwell', $this->books[2]->author);
        $this->assertSame('Jane Austen', $this->books[3]->author);
    }
}