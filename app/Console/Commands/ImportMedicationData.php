<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MedicationImportService;

class ImportMedicationData extends Command
{
    // protected $signature = 'import:medications {limit=100}';
    // protected $description = trans('messages.import_medications_description');
    protected $signature = 'import:medications {limit=100}';
    protected $description = 'Import medications and allergies data from OpenFDA';
    
    protected $medicationImportService;
    
    public function __construct(MedicationImportService $medicationImportService)
    {
        parent::__construct();
        $this->medicationImportService = $medicationImportService;
    }

    public function handle()
    {
        $limit = $this->argument('limit');

        $this->info(trans('messages.importing_medications', ['limit' => $limit]));
        
        try {
            $bar = $this->output->createProgressBar($limit);
            $bar->start();
            
            $this->medicationImportService->setProgressBar($bar);
            $stats = $this->medicationImportService->importMedications($limit);
            
            $bar->finish();
            $this->newLine();
            
            $this->info(trans('messages.import_completed'));
            $this->info(trans('messages.import_stats', ['medicationsAdded' => $stats['medicationsAdded'], 'allergiesAdded'   => $stats['allergiesAdded']]));
            $this->info(trans('messages.skipped_records', ['skippedRecords' => $stats['skippedRecords']]));
            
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
