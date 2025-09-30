<?php

class Book{
    public $author;
    public $title;
    public $status;


    public function __construct($title, $author, $status = 'available') {
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }

    public function display($id) {
        echo "ID: {$id} // Title: ". $this->title . " // Author: " . $this->author. "// Status: " . $this->status . "\n\n";
    }

    public function setstatus() {
        if ($this->status == 'available') {
            $this->status = 'not available';
        } else {
            $this->status = 'available';
        }
    } 
}      