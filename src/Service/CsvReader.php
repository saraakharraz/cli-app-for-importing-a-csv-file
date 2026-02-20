<?php
namespace App\Service;

use League\Csv\Reader;
use League\Csv\Exception;

class CsvReader
{
    public function csvread(string $filePath): iterable
    {
        if (!file_exists($filePath)) {
            throw new \InvalidArgumentException("Le fichier n'existe pas : $filePath");
        }

        try {
            $csv = Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset(0); 
            return $csv->getRecords();
        } catch (Exception $e) {
            throw new \RuntimeException("Erreur lors de la lecture du CSV :" . $e->getMessage());
        }
    }
}