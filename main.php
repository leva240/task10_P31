<?php

require_once __DIR__ . '/src/Student.php';
require_once __DIR__ . '/src/Group.php';
require_once __DIR__ . '/functions.php';

use app\Student;
use app\Group;

$student1 = new Student("Никита", "Петров");
$student2 = new Student("Аня", "Сергеевна");
$student3 = new Student("Алексей", "Бобиков");

$student1->addGrade(4);
$student1->addGrade(5);
$student1->addGrade(5);

$student2->addGrade(3);
$student2->addGrade(4);
$student2->addGrade(5);

$student3->addGrade(3);
$student3->addGrade(2);
$student3->addGrade(3);

$group = new Group("Группа П-31");
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

echo "=== Информация о студентах ===\n";
printStudentInfo($student1);
printStudentInfo($student2);
printStudentInfo($student3);

echo "\n=== Информация о группе ===\n";
printGroupInfo($group);

$best = $group->getBestStudent();
if ($best) {
    echo "\nЛучший студент: {$best->firstName} {$best->lastName} (оценка: {$best->getAverage()})\n";
}