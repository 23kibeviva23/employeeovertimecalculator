<?php

function addEmployee(&$employees, $name, $wage, $regularHours) {
    $employees[] = [
        "name" => $name,
        "wage" => (float)$wage,
        "regular_hours" => (float)$regularHours,
        "overtime_logs" => []
    ];
}

function addOvertime(&$employees, $name, $hours) {
    foreach ($employees as &$emp) {
        if (strtolower($emp["name"]) === strtolower($name)) {
            $emp["overtime_logs"][] = (float)$hours;
            return;
        }
    }
}

function getTotalOvertimeHours($emp) {
    $total = 0;
    foreach ($emp["overtime_logs"] as $h) {
        $total += $h;
    }
    return $total;
}

function getOvertimePay($emp) {
    return getTotalOvertimeHours($emp) * $emp["wage"] * 1.5;
}

function getTotalWages($emp) {
    return ($emp["regular_hours"] * $emp["wage"]) + getOvertimePay($emp);
}

function totalOvertimePayout($employees) {
    $sum = 0;
    foreach ($employees as $emp) {
        $sum += getOvertimePay($emp);
    }
    return $sum;
}

function averageOvertimePay($employees) {
    if (count($employees) == 0) return 0;

    $sum = 0;
    foreach ($employees as $emp) {
        $sum += getOvertimePay($emp);
    }

    return $sum / count($employees);
}

function maxOvertimeEmployee($employees) {
    if (empty($employees)) return "None";

    $max = 0;
    $name = "None";

    foreach ($employees as $emp) {
        $hours = getTotalOvertimeHours($emp);
        if ($hours > $max) {
            $max = $hours;
            $name = $emp["name"];
        }
    }

    return $name;
}

function filterEmployeesByName($employees, $term) {
    return array_filter($employees, function($emp) use ($term) {
        return stripos($emp["name"], $term) !== false;
    });
}

function deleteLastOvertime(&$employees, $name) {
    foreach ($employees as &$emp) {
        if (strtolower($emp["name"]) === strtolower($name)) {
            array_pop($emp["overtime_logs"]);
        }
    }
}
?>