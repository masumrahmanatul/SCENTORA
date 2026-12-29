<?php

require_once __DIR__ . "/db.php";

function prepareQuery($conn, $sql, $values)
{
    $stmt = mysqli_prepare($conn, $sql);

    if (count($values) > 0) {
        $types = str_repeat("s", count($values));
        mysqli_stmt_bind_param($stmt, $types, ...$values);
    }

    mysqli_stmt_execute($stmt);
    return $stmt;
}

function selectQuery($conn, $sql, $values = [])
{
    if (empty($values)) {
        return mysqli_query($conn, $sql);
    }

    $stmt = prepareQuery($conn, $sql, $values);
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function getRows($conn, $sql, $values = [])
{
    $result = selectQuery($conn, $sql, $values);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function getRow($conn, $sql, $values = [])
{
    $result = selectQuery($conn, $sql, $values);
    return mysqli_fetch_assoc($result);
}

function saveQuery($conn, $sql, $values = [])
{
    $stmt = prepareQuery($conn, $sql, $values);
    $changed = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    return $changed;
}
