<?php
$servername = "localhost";
$database = "p1solution34";
$username = "root";
$password = "1";
global $mysqli;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = mysqli_connect($servername, $username, $password, $database);
if (!$mysqli)
{
    die("Connection failed: " . mysqli_connect_error());
}

function getQuery(string $query)
{
    $stmt = $GLOBALS['mysqli']->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

function getPrepare(string $query, $params, $types = "s")
{
    $stmt = $GLOBALS['mysqli']->prepare($query);
    if (!empty($types)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

function handleQueryWithTable($query, $fields, $params, $types)
{
    $result = getPrepare($query, $params, $types);
    $response = "<table style='width:100%'><tr>";
    foreach ($fields as $field => $name)
    {
        $response .= "<th>" . $name . "</th>";
    }
    $response .= "</tr>";
    while ($row = $result->fetch_assoc())
    {
        $response .= "<tr>";
        foreach ($fields as $field => $name)
        {
            $response .= "<td>" . $row[$field] . "</d>";
        }
        $response .= "</tr>";
    }
    $response .= "</table>";
    return $response;
}

function handleComboBoxInput($query, $value, $option, $name){
    $rows = getQuery($query);
    $response = "<select name='".$name."'>";
    while ($row = $rows->fetch_assoc())
    {
        $response .= "<option value='".$row[$value]."'>".$row[$option]."</option>";
    }
    $response .= "</select>";
    return $response;
}
?>