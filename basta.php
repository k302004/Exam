<?php
// The Teenager: Find everyone between 13 and 19 years old.
$jsonData = file_get_contents('dataset.json');
$people = json_decode($jsonData, true);

$teenagers = [];


foreach ($people as $person) {
    if ($person['age'] >= 13 && $person['age'] <= 19) {
        $teenagers[] = [
            'name' => $person['first_name'] . ' ' . $person['last_name'],
            'age' => $person['age'],
        ];
    }
}

echo "Teenagers Found (" . count($teenagers) . "):\n";
foreach ($teenagers as $teen) {
    echo "Name: {$teen['name']} | Age: {$teen['age']} \n";
}
?>