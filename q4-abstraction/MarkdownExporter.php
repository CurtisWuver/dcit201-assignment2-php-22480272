<?php
declare(strict_types=1);

/*
 * Name: Curtis Kafui Wuver
 * Student ID: 22480272
 * Question 4: Abstraction - MarkdownExporter
 */

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return "# " . $this->title . PHP_EOL . PHP_EOL . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
