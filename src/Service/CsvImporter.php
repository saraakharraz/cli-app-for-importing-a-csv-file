<?php
namespace App\Service;

use App\Database\Database;
use PDO;

class CsvImporter
{
    private Database $database;
    private CsvReader $reader;
    private CsvValidator $validator;
    private int $batchSize;

    public function __construct(Database $database, CsvReader $reader, CsvValidator $validator, int $batchSize = 100)
    {
        $this->database = $database;
        $this->reader = $reader;
        $this->validator = $validator;
        $this->batchSize = $batchSize;
    }

   public function import(string $filePath, string $tableName): array
{
    $startTime = microtime(true);

    $records = $this->reader->csvread($filePath);

    $imported = 0;
    $skipped = 0;
    $total = 0;
    $batch = [];
    $skippedRows = [];

    foreach ($records as $lineNumber => $row) {
        $total++;
        if (!$this->validator->isValid($row)) {
            $skipped++;
            $skippedRows[] = "Line $lineNumber skipped: invalid data";
            continue;
        }

        $batch[] = $row;

        if (count($batch) >= $this->batchSize) {
            $this->insertBatch($tableName, $batch);
            $imported += count($batch);
            $batch = [];
        }
    }

    if (!empty($batch)) {
        $this->insertBatch($tableName, $batch);
        $imported += count($batch);
    }

    $duration = round(microtime(true) - $startTime, 2);

    
    return [
        'total' => $total,
        'imported' => $imported,
        'skipped' => $skipped,
        'skippedRows' => $skippedRows,
        'execution_time' => $duration,
    ];
}

   private function insertBatch(string $tableName, array $batch): void
{
    $pdo = $this->database->getConnection();
    $pdo->beginTransaction();

    try {
       $values=[];
       $params=[];

        foreach ($batch as $i => $row) {
        $values[] = "(:customer_id_$i, :first_name_$i, :last_name_$i, :company_$i, :city_$i,
                      :country_$i, :phone_1_$i, :phone_2_$i, :email_$i, :subscription_date_$i, :website_$i)";
        $params[":customer_id_$i"] = $row['Customer Id'] ?? null;
        $params[":first_name_$i"] = $row['First Name'] ?? null;
        $params[":last_name_$i"] = $row['Last Name'] ?? null;
        $params[":company_$i"] = $row['Company'] ?? null;
        $params[":city_$i"] = $row['City'] ?? null;
        $params[":country_$i"] = $row['Country'] ?? null;
        $params[":phone_1_$i"] = $row['Phone 1'] ?? null;
        $params[":phone_2_$i"] = $row['Phone 2'] ?? null;
        $params[":email_$i"] = $row['Email'] ?? null;
        $params[":subscription_date_$i"] = $row['Subscription Date'] ?? null;
        $params[":website_$i"] = $row['Website'] ?? null;
    }
     $sql = "INSERT IGNORE INTO $tableName
            (customer_id, first_name, last_name, company, city, country, phone_1, phone_2, email, subscription_date, website)
            VALUES " . implode(", ", $values);
        $pdo->prepare($sql)->execute($params);    
        $pdo->commit();
    } catch (\Exception $e) {
        $pdo->rollback();
        throw new \RuntimeException("Error inserting batch: " . $e->getMessage());
    }

    }
}