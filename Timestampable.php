<?php
declare(strict_types=1);
// Name: Boakye Vanessa Sedinam | Student ID: 22442108 | Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
