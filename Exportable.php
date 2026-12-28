<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
