<?php

use app\Student;
use app\Group;

function printStudentInfo(Student $student):void
{
    $studentAverage = $student->getAverage();
    echo "Студент: {$student->firstName} {$student->lastName}, Средний балл : {$studentAverage}, \n";
}


function printGroupInfo(Group $group): void
{
    $groupAverage = $group->getGroupAverage();
    echo "Группа: {$group->groupName}\n";
    echo "Количество студентов: " . count($group->students) . "\n";
    echo "Средний балл группы: {$groupAverage}\n";
}