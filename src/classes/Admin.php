<?php

include_once "User.php";

class Admin extends User {

    private bool $highAccess;

    public function __construct(int $highAccess) {
        $this -> highAccess = $highAccess;
    }

    public function addBan(int $userID) : bool {}
    public function checkBan(int $userID) : bool {}
    public function removeBan(int $userID) : bool {}

}