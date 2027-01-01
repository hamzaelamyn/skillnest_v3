<?php

class Enrollment {

    private int $id;
    private int $user_id;
    private int $course_id;
    private int $progress;

    public function __construct(int $id, int $user_id, int $course_id, int $progress) {
        $this -> id = $id;
        $this -> user_id = $user_id;
        $this -> course_id = $course_id;
        $this -> progress = $progress;
    }

    public function getID() : int {
        return $this -> id;
    }

    public function getUserID() : int {
        return $this -> user_id;
    }

    public function getCourseID() : int {
        return $this -> course_id;
    }

    public function getProgress() : int {
        return $this -> progress;
    }

    public function setProgress(int $progress) :bool {
        return $this -> progress = $progress;
    }

}