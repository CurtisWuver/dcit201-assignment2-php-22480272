<?php
declare(strict_types=1);

/*
 * Name: Curtis Kafui Wuver
 * Student ID: 22480272
 * Question 4: Abstraction
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
