<?php

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $output = "# " . $this->title . "\n\n";

        $output .= "| " . implode(" | ", $columns) . " |\n";

        $output .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $output;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        return "\n**" . $count . " records**\n\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}