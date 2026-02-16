<?php
// find everyone working at Accenture or Globe Telecom

$data = file_get_contents("dataset.json");
$data = json_decode($data);

foreach ($data as $person) {

    if (!isset($person->company)) {
        continue;
    }

    $company = strtolower(trim($person->company));

    if ($company === "accenture" || $company === "globe telecom") {
        echo $person->id . " - " .
             $person->first_name . " " .
             $person->middle_name . " " .
             $person->last_name .
             " (" . $person->company . ")";
        echo "\n";
    }
}
?>
