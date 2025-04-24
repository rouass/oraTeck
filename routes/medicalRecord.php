<?php

use App\Http\Controllers\Document\UploadMedicalRecordDocumentController;

Route::post('/medical-records/{record_id}/documents', UploadMedicalRecordDocumentController::class);