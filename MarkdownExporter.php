<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 4: Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $titleLine = "# {$this->title}";
        $headerLine = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return $titleLine . PHP_EOL . PHP_EOL . $headerLine . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
    protected function formatFooter(int $count): string
    {
        return PHP_EOL.parent::formatFooter ($count);
    }
}
