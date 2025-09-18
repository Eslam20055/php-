<?php
class Book {
    private $title;
    private $author;
    private $price;

    public function __construct($title, $author, $price) {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
    }

    public function getDetails() {
        return [
            "Title" => $this->title,
            "Author" => $this->author,
            "Price" => $this->price . " EGP"
        ];
    }
}

class EBook extends Book {
    private $fileSize;

    public function __construct($title, $author, $price, $fileSize) {
        parent::__construct($title, $author, $price);
        $this->fileSize = $fileSize;
    }

    public function getDetails() {
        $details = parent::getDetails();
        $details["File Size"] = $this->fileSize . " MB";
        return $details;
    }
}

class Member {
    private $name;
    private $memberId;

    public function __construct($name, $memberId) {
        $this->name = $name;
        $this->memberId = $memberId;
    }

    public function displayInfo() {
        return [
            "Name" => $this->name,
            "ID" => $this->memberId
        ];
    }
}

class Library {
    private $books = [];
    private $members = [];
    private static $totalBooks = 0;

    public function addBook(Book $book) {
        $this->books[] = $book;
        self::$totalBooks++;
    }

    public function addMember(Member $member) {
        $this->members[] = $member;
    }

    public function showBooks() {
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr><th>Title</th><th>Author</th><th>Price</th><th>File Size</th></tr>";
        foreach ($this->books as $book) {
            $details = $book->getDetails();
            echo "<tr>
                    <td>{$details['Title']}</td>
                    <td>{$details['Author']}</td>
                    <td>{$details['Price']}</td>
                    <td>" . ($details['File Size'] ?? '-') . "</td>
                  </tr>";
        }
        echo "</table>";
    }

    public function showMembers() {
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr><th>Name</th><th>ID</th></tr>";
        foreach ($this->members as $member) {
            $info = $member->displayInfo();
            echo "<tr>
                    <td>{$info['Name']}</td>
                    <td>{$info['ID']}</td>
                  </tr>";
        }
        echo "</table>";
    }

    public static function getTotalBooks() {
        return self::$totalBooks;
    }
}

function printDetails($obj) {
    echo "<ul>";
    if ($obj instanceof Book || $obj instanceof EBook) {
        foreach ($obj->getDetails() as $key => $value) {
            echo "<li><b>$key:</b> $value</li>";
        }
    } elseif ($obj instanceof Member) {
        foreach ($obj->displayInfo() as $key => $value) {
            echo "<li><b>$key:</b> $value</li>";
        }
    }
    echo "</ul>";
}

$library = new Library();

$book1 = new Book("PHP Essentials", "Eslam", 200);
$book2 = new Book("MySQL Mastery", "Reda", 250);
$ebook1 = new EBook("Learn PHP Online", "Yassen", 150, 5);

$library->addBook($book1);
$library->addBook($book2);
$library->addBook($ebook1);

$member1 = new Member("Eslam", 101);
$member2 = new Member("Amany", 102);

$library->addMember($member1);
$library->addMember($member2);

echo "<h3>All Books:</h3>";
$library->showBooks();

echo "<h3>All Members:</h3>";
$library->showMembers();

echo "<h3>Total Books in Library: " . Library::getTotalBooks() . "</h3>";

echo "<h3>Polymorphism Examples:</h3>";
printDetails($book1);
printDetails($ebook1);
printDetails($member1);
?>
