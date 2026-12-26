<?php

require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = "output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . "/" . $basename . "." . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}