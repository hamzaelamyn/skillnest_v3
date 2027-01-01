<?php

class User {

    private int $id;
    private string $username;
    private string $email;
    private string $password:
    private int $role_id;

    public function __construct(int $id, string $username, string $email, string $password, int $role_id) {
        $this -> id = $id;
        $this -> username = $username;
        $this -> email = $email;
        $this -> password = $password;
        $this -> role_id = $role_id;
    }

    public function getID() : int {
        return $this -> id;
    }

    public function getUsername() : string {
        return $this -> username;
    }

    public function setUsername(string $username) : bool {
        return $this -> username = $username;
    }

    public function getEmail() : string {
        return $this -> email;
    }

    public function setEmail(string $email) : bool {
        return $this -> email = $email;
    }

    public function getPassword() : string {
        return $this -> password;
    }

    public function setPassword(string $password) : bool {
        return $this -> password = $password;
    }

    public function getRoleID() : int {
        return $this -> role_id;
    }

    public function setPassword(int $role_id) : bool {
        return $this -> role_id = $role_id;
    }

}