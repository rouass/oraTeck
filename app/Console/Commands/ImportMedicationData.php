<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MedicationImportService;

class ImportMedicationData extends Command
{
    protected $signature = 'import:medications {limit=100} {--start=0} {--batch-size=100}';
    protected $description = 'Import medications and allergies data from OpenFDA with pagination support';
    
    protected $medicationImportService;
    
    public function __construct(MedicationImportService $medicationImportService)
    {
        parent::__construct();
        $this->medicationImportService = $medicationImportService;
    }
    
    public function handle()
    {
        $limit = $this->argument('limit');
        $start = $this->option('start');
        $batchSize = $this->option('batch-size');
        
        $this->info(trans('messages.importing_medications', [
            'start' => $start,
            'limit' => $limit,
            'batch_size' => $batchSize
        ]));
        
        try {
            $batches = ceil(($limit - $start) / $batchSize);
            $totalStats = [
                'medicationsAdded' => 0,
                'allergiesAdded' => 0,
                'skippedRecords' => 0,
            ];
            
            $bar = $this->output->createProgressBar($batches);
            $bar->start();
            
            for ($i = 0; $i < $batches; $i++) {
                $currentStart = $start + ($i * $batchSize);
                $currentLimit = min($batchSize, $limit - ($currentStart - $start));
                
                $this->info("\nProcessing batch " . ($i + 1) . " of $batches (start: $currentStart, limit: $currentLimit)");
                
                $stats = $this->medicationImportService->importMedicationsBatch($currentStart, $currentLimit);
                
                $totalStats['medicationsAdded'] += $stats['medicationsAdded'];
                $totalStats['allergiesAdded'] += $stats['allergiesAdded'];
                $totalStats['skippedRecords'] += $stats['skippedRecords'];
                
                $bar->advance();
                
                sleep(1);
            }
            
            $bar->finish();
            $this->newLine(2);
            
            $this->info(trans('messages.import_completed'));
            $this->info(trans('messages.import_stats', [
                'medicationsAdded' => $totalStats['medicationsAdded'],
                'allergiesAdded' => $totalStats['allergiesAdded']
            ]));
            $this->info(trans('messages.skipped_records', [
                'skippedRecords' => $totalStats['skippedRecords']
            ]));
            
            $nextStart = $start + $limit;
            $this->info("\nTo continue from where you left off, run:");
            $this->line("php artisan import:medications {$limit} --start={$nextStart} --batch-size={$batchSize}");
            
        } catch (\Exception $e) {
            $this->error(trans('messages.import_error', ['error' => $e->getMessage()]));
            
            if ($this->getOutput()->isVerbose()) {
                $this->error($e->getTraceAsString());
            }
            return 1;
        }
        
        return 0;
    }
}