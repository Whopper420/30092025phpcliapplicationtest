<?php
require_once 'Book.php';
$continue = true;
$books = [
    1 => new Book("The Great Gatsby","F. Scott Fitzgerald"),
    2 => new Book("1984","George Orwell"),
    3 => new Book("Pride and Prejudice","Jane Austen"),
];

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $books[] = new book($title,$author);
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayall($books) {
    foreach ($books as $id => $book) {
        $book->display($id);
    }
}

function setstatus(&$books) {
    $id = readline("Enter book ID you want to change status: ");
    $books[$id]->setstatus();
}


echo "\n\nWelcome to the Library\n";

do {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - quit\n";
    echo "6 - set status of book\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            displayall($books);
            break;
        case 2:
            $id = readline("Enter book id: ");
            $books[$id]->display($id);
            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 5:
            echo "Goodbye!\n";
            $continue = false;
            break;
        case 6:
            setstatus($books);
            break;
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };

} while ($continue == true);