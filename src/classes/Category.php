<?php 

class Category {

    private int $id;
    private string $name;
    private string $description;

    public function __construct(int $id, string $name, string $description) {
        $this -> id = $id;
        $this -> name = $name;
        $this -> description = $description;
    }

    public function getID() :int {
        return $this -> id;
    }

    public function setID(int $id) :bool {
        $this -> id = $id;
        return true;
    }
    
    public function getName() :string {
        return $this -> name;
    }

    public function setName(string $name) :bool {
        $this -> name = $name;
        return true;
    }

    public function getDescription() :string {
        return $this -> description;
    }

    public function setDescription(string $description) :bool {
        $this -> description = $description;
        return true;
    }

}