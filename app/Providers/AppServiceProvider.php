<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use App\Interfaces\Admin\BlockRepositoryInterface;
use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Interfaces\AssistantRepositoryInterface;
use App\Interfaces\DoctorRepositoryInterface;
use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Interfaces\PatientRepositoryInterface;
use App\Interfaces\AllergyCheckServiceInterface;
use App\Interfaces\AllergyRepositoryInterface;
use App\Interfaces\MedicationRepositoryInterface;
use App\Interfaces\PasswordReset\ResetPasswordRepositoryInterface;
use App\Interfaces\PrescriptionRepositoryInterface;
use App\Interfaces\PatientHospital\PatientHospitalRepositoryInterface;
use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Interfaces\PatientDepartmentRegistrationServiceInterface;
use App\Interfaces\Exam\ExamServiceInterface;
use App\Interfaces\Report\ReportServiceInterface;
use App\Interfaces\Report\ReportRepositoryInterface;
use App\Interfaces\Exam\ExamRepositoryInterface;
use App\Interfaces\TransferRecordRepositoryInterface;
use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use App\Interfaces\Doctor\DoctorPatientServiceInterface;
use App\Interfaces\Patient\PatientSearchRepositoryInterface;
use App\Interfaces\Patient\PatientStatusRepositoryInterface;
use App\Interfaces\Patient\PatientUpdateRepositoryInterface;
use App\Interfaces\Patient\PatientProfileRepositoryInterface;
use App\Interfaces\Appointment\AppointmentRepositoryInterface;
use App\Interfaces\Appointment\AppointmentServiceInterface;
use App\Models\Hospital;
use App\Repositories\Admin\HospitalRepository;
use App\Repositories\Admin\BlockRepository;
use App\Repositories\Admin\UserInvitationRepository;
use App\Repositories\Admin\DepartmentRepository;
use App\Repositories\AssistantRepository;
use App\Repositories\DoctorRepository;
use App\Repositories\DoctorDepartmentRepository;
use App\Repositories\PatientRepository;
use App\Services\AllergyCheckService;
use App\Repositories\AllergyRepository;
use App\Repositories\MedicationRepository;
use App\Repositories\PasswordReset\ResetPasswordRepository;
use App\Repositories\PrescriptionRepository;
use App\Repositories\PatientHospitalRepository;
use App\Repositories\DepartmentPatientRepository;
use App\Services\ExamService;
use App\Services\ReportService;
use App\Repositories\ReportRepository;
use App\Repositories\ExamRepository;
use App\Repositories\TransferRecordRepository;
use App\Repositories\DoctorPatientRepository;
use App\Services\DoctorPatientService;
use App\Repositories\Patient\PatientSearchRepository;
use App\Repositories\Patient\PatientStatusRepository;
use App\Repositories\Patient\PatientUpdateRepository;
use App\Repositories\Patient\PatientProfileRepository;
use App\Services\PatientService;
use App\Services\Patient\PatientSearchService;
use App\Services\Patient\PatientStatusService;
use App\Services\Patient\PatientUpdateService;
use App\Services\Patient\PatientProfileService;
use App\Services\RegisterPatientToDepartmentService;
use App\Services\RegisterPatientToHospitalService;
use App\Repositories\Appointment\AppointmentRepository;
use App\Services\Appointment\AppointmentService;
use App\Interfaces\Document\DocumentRepositoryInterface;
use App\Interfaces\Document\DocumentServiceInterface;
use App\Repositories\Document\DocumentRepository;
use App\Services\Document\DocumentService;
use App\Repositories\MedicalRecord\MedicalRecordAccessRepository;
use App\Interfaces\MedicalRecord\MedicalRecordAccessInterface;
use App\Services\OCR\OCRService;
use App\Services\Document\DocumentOCRService;
use App\Interfaces\Notification\NotificationServiceInterface;
use App\Services\Notification\NotificationService;
use App\Interfaces\Notification\PatientNotificationSettingRepositoryInterface;
use App\Repositories\Notification\PatientNotificationSettingRepository;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Passport::tokensExpireIn(now()->addDays(15));
        Passport::refreshTokensExpireIn(now()->addDays(30));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));
        Passport::enablePasswordGrant();

        $this->app->bind(ResetPasswordRepositoryInterface::class, ResetPasswordRepository::class);
        $this->app->bind(HospitalRepositoryInterface::class, HospitalRepository::class);
        $this->app->bind(BlockRepositoryInterface::class, BlockRepository::class);
        $this->app->bind(UserInvitationRepositoryInterface::class, UserInvitationRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
        $this->app->bind(AssistantRepositoryInterface::class, AssistantRepository::class);
        $this->app->bind(DoctorRepositoryInterface::class, DoctorRepository::class);
        $this->app->bind(DoctorDepartmentRepositoryInterface::class, DoctorDepartmentRepository::class);
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(AllergyCheckServiceInterface::class, AllergyCheckService::class);
        $this->app->bind(AllergyRepositoryInterface::class, AllergyRepository::class);
        $this->app->bind(MedicationRepositoryInterface::class, MedicationRepository::class);
        $this->app->bind(PrescriptionRepositoryInterface::class, PrescriptionRepository::class);
        $this->app->bind(PatientHospitalRepositoryInterface::class, PatientHospitalRepository::class);
        $this->app->bind(DepartmentPatientRepositoryInterface::class, DepartmentPatientRepository::class);
        $this->app->bind(PatientDepartmentRegistrationServiceInterface::class, PatientService::class);
        $this->app->bind(ExamServiceInterface::class, ExamService::class);
        $this->app->bind(ReportServiceInterface::class, ReportService::class);
        $this->app->bind(ReportRepositoryInterface::class, ReportRepository::class);
        $this->app->bind(ExamRepositoryInterface::class, ExamRepository::class);
        $this->app->bind(TransferRecordRepositoryInterface::class, TransferRecordRepository::class);
        $this->app->bind(DoctorPatientRepositoryInterface::class, DoctorPatientRepository::class);
        $this->app->bind(DoctorPatientServiceInterface::class, DoctorPatientService::class);
        
        $this->app->bind(PatientStatusRepositoryInterface::class, PatientStatusRepository::class);
        $this->app->bind(PatientSearchRepositoryInterface::class, PatientSearchRepository::class);
        $this->app->bind(PatientUpdateRepositoryInterface::class, PatientUpdateRepository::class);
        $this->app->bind(PatientProfileRepositoryInterface::class, PatientProfileRepository::class);
        
        $this->app->bind(PatientSearchService::class, function ($app) {return new PatientSearchService($app->make(PatientSearchRepositoryInterface::class));});
        $this->app->bind(PatientStatusService::class, function ($app) {return new PatientStatusService($app->make(PatientStatusRepositoryInterface::class));});
        $this->app->bind(PatientUpdateService::class, function ($app) {return new PatientUpdateService($app->make(PatientUpdateRepositoryInterface::class));});
        $this->app->bind(PatientProfileService::class, function ($app) {return new PatientProfileService($app->make(PatientProfileRepositoryInterface::class));});
        
        $this->app->bind(RegisterPatientToDepartmentService::class, RegisterPatientToDepartmentService::class);
        $this->app->bind(RegisterPatientToHospitalService::class, RegisterPatientToHospitalService::class);
        $this->app->bind(AppointmentRepositoryInterface::class, AppointmentRepository::class);
        $this->app->bind(AppointmentServiceInterface::class, AppointmentService::class);
        $this->app->bind(DocumentRepositoryInterface::class, DocumentRepository::class);
        $this->app->bind(DocumentServiceInterface::class, DocumentService::class);
        $this->app->bind(MedicalRecordAccessInterface::class, MedicalRecordAccessRepository::class);
        $this->app->singleton(OCRService::class, function ($app) {return new OCRService();});
        $this->app->singleton(DocumentOCRService::class, function ($app) {return new DocumentOCRService($app->make(OCRService::class));});
        $this->app->bind(DocumentServiceInterface::class, DocumentService::class);
        $this->app->singleton(OCRService::class, function ($app) {return new OCRService();});
        $this->app->bind(DocumentServiceInterface::class, DocumentService::class);
     $this->app->bind(PatientNotificationSettingRepositoryInterface::class, PatientNotificationSettingRepository::class);
        $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
    }

}