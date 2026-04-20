<?php

$tasks = [
    ["id" => 1, "done" => false],
    ["id" => 2, "done" => false],
];


$updatedTasks = array_map(function ($task) {
    if ($task["id"] === 2) {
        return [
            "id" => $task["id"],
            "done" => true,
        ];
    }

    return $task;
}, $tasks);



echo "Original \$tasks: " . json_encode($tasks) . "\n";
echo "Updated \$updatedTasks: " . json_encode($updatedTasks) . "\n";

?>
