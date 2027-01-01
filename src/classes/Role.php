<?php

class Role {

    private int $id;
    private string $name;

    public function __construct(int $id, string $name) {
        $this -> id = $id;
        $this -> name = $name;
    }

    public function getID() : int {
        return $this -> id;
    }

    public function getName() : string {
        return $this -> name;
    }

    public function setName(string $name) : bool {
        return $this -> name = $name;
    }

}