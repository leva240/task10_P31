<?php

namespace app;

class Student
{

    public string $firstName;

    public string $lastName;

    public array $grades = [];

    public function __construct(string $firstName, string $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function addGrade($grade)
    {
        $this->grades[] = (int)$grade;
    }
    
    public function getAverage(): float|int
    {
        return array_sum($this->grades)/count($this->grades);
    }
}