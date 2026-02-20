<?php

namespace App\Service;

class CsvValidator
{
    public function isValid(array $row): bool
    {
        if (empty($row['Customer Id']) || empty($row['Email'])) {
            return false;
        }

        if (!filter_var($row['Email'], FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        return true;
    }
}

 
