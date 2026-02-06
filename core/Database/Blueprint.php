<?php
namespace Hexa\Core\Database;

class Blueprint
{
    protected $columns = [];

    public function id()
    {
        $this->columns[] = "id INT AUTO_INCREMENT PRIMARY KEY";
    }

    public function string($name, $length = 255)
    {
        $this->columns[] = "$name VARCHAR($length) NOT NULL";
    }

    public function text($name)
    {
        $this->columns[] = "$name TEXT NOT NULL";
    }

    public function integer($name)
    {
        $this->columns[] = "$name INT NOT NULL";
    }

    public function timestamps()
    {
        $this->columns[] = "created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
        $this->columns[] = "updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP";
    }

    public function build()
    {
        return implode(",\n            ", $this->columns);
    }
}