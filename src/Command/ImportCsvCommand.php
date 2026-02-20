<?php
namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use App\Service\CsvImporter;

#[AsCommand(
    name: 'csv:import',
    description: 'Import customers CSV into MySQL'
)]
class ImportCsvCommand extends Command
{
    private CsvImporter $importer;

    public function __construct(CsvImporter $importer)
    {
        $this->importer = $importer;
        parent::__construct(); 
    }

    protected function configure(): void
    {
        $this
            ->addArgument('file', InputArgument::REQUIRED, 'CSV file path')
            ->addArgument('table', InputArgument::REQUIRED, 'Table to import into');
    }

   protected function execute(InputInterface $input, OutputInterface $output): int
{
    $file = $input->getArgument('file');
    $table = $input->getArgument('table');

    $output->writeln("Import CSV - Batch Processing");
    $output->writeln("File: $file");
    $output->writeln("Table: $table");

    // Get stats from importer
    $stats = $this->importer->import($file, $table);

    $output->writeln("");
    $output->writeln("Import Results");
    $output->writeln("================");
    $output->writeln("Total rows: {$stats['total']}");
    $output->writeln("Imported: {$stats['imported']}");
    $output->writeln("Skipped:  {$stats['skipped']}");

    if (!empty($stats['skippedRows'])) {
        $output->writeln("\nSkipped details:");
        foreach ($stats['skippedRows'] as $msg) {
            $output->writeln($msg);
        }
    }

    $output->writeln("Execution time: {$stats['execution_time']} seconds");

    return Command::SUCCESS;
}
}