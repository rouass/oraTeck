<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use App\Interfaces\Admin\BlockRepositoryInterface;
use App\Models\Hospital;
use App\Repositories\Admin\HospitalRepository;
use App\Repositories\Admin\BlockRepository;
use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use App\Repositories\Admin\UserInvitationRepository;
use App\Repositories\AssistantRepository;
use App\Interfaces\AssistantRepositoryInterface;
use App\Repositories\DoctorRepository;
use App\Interfaces\DoctorRepositoryInterface;
use App\Repositories\DoctorDepartmentRepository;
use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Repositories\Admin\DepartmentRepository;
use App\Interfaces\PatientRepositoryInterface;
use App\Repositories\PatientRepository;
use App\Interfaces\AllergyCheckServiceInterface;
use App\Services\AllergyCheckService;
use App\Interfaces\AllergyRepositoryInterface;
use App\Repositories\AllergyRepository;
use App\Interfaces\MedicationRepositoryInterface;
use App\Repositories\MedicationRepository;
use App\Interfaces\PasswordReset\ResetPasswordRepositoryInterface;
use App\Repositories\PasswordReset\ResetPasswordRepository;
use App\Interfaces\PrescriptionRepositoryInterface;
use App\Repositories\PrescriptionRepository;
use App\Interfaces\PatientHospital\PatientHospitalRepositoryInterface;
use App\Repositories\PatientHospitalRepository;
use App\Interfaces\DepartmentPatientRepositoryInterface;
use App\Repositories\DepartmentPatientRepository;
use App\Interfaces\DocumentRepositoryInterface;
use App\Repositories\DocumentRepository;
use App\Interfaces\Exam\ExamServiceInterface;
use App\Interfaces\Report\ReportServiceInterface;
use App\Services\ExamService;
use App\Services\ReportService;
use App\Interfaces\Report\ReportRepositoryInterface;
use App\Repositories\ReportRepository;
use App\Repositories\ExamRepository;
use App\Interfaces\Exam\ExamRepositoryInterface;
use App\Interfaces\TransferRecordRepositoryInterface;
use App\Repositories\TransferRecordRepository;
use App\Interfaces\Doctor\DoctorPatientRepositoryInterface;
use App\Interfaces\Doctor\DoctorPatientServiceInterface;
use App\Repositories\DoctorPatientRepository;
use App\Services\DoctorPatientService;
use App\Interfaces\Doctor\PatientMedicalRecordRepositoryInterface;
use App\Repositories\PatientMedicalRecordRepository;
use App\Interfaces\Doctor\PatientMedicalRecordServiceInterface;
use App\Services\PatientMedicalRecordService;
use App\Interfaces\DocumentViewInterface;
use App\Services\DocumentService;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Passport::tokensExpireIn(now()->addDays(15));
        Passport::refreshTokensExpireIn(now()->addDays(30));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));
        Passport::enablePasswordGrant();

        $this->app->bind(ResetPasswordRepositoryInterface::class,ResetPasswordRepository::class);
        $this->app->bind(HospitalRepositoryInterface::class, HospitalRepository::class);
        $this->app->bind(BlockRepositoryInterface::class, BlockRepository::class);
        $this->app->bind(DepartmentRepositoryInterface::class, DepartmentRepository::class);
        $this->app->bind(AssistantRepositoryInterface::class,AssistantRepository::class);
        $this->app->bind(UserInvitationRepositoryInterface::class, UserInvitationRepository::class);
        $this->app->bind(DoctorRepositoryInterface::class, DoctorRepository::class);
        $this->app->bind(DoctorDepartmentRepositoryInterface::class, DoctorDepartmentRepository::class);
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(AllergyCheckServiceInterface::class, AllergyCheckService::class);
        $this->app->bind(AllergyRepositoryInterface::class, AllergyRepository::class);
        $this->app->bind(MedicationRepositoryInterface::class, MedicationRepository::class);
        $this->app->bind(MedicationRepositoryInterface::class, MedicationRepository::class);
        $this->app->bind(PrescriptionRepositoryInterface::class, PrescriptionRepository::class);
        $this->app->bind(PatientHospitalRepositoryInterface::class, PatientHospitalRepository::class);
        $this->app->bind(DepartmentPatientRepositoryInterface::class,DepartmentPatientRepository::class);
        $this->app->bind(DocumentRepositoryInterface::class, DocumentRepository::class);
        $this->app->bind(ReportServiceInterface::class, ReportService::class);
        $this->app->bind(ExamServiceInterface::class, ExamService::class);
        $this->app->bind(ReportServiceInterface::class, ReportService::class);
        $this->app->bind(ReportRepositoryInterface::class, ReportRepository::class);
        $this->app->bind(ExamRepositoryInterface::class, ExamRepository::class);
        $this->app->bind(TransferRecordRepositoryInterface::class, TransferRecordRepository::class);
        $this->app->bind(DoctorPatientRepositoryInterface::class, DoctorPatientRepository::class);
        $this->app->bind(DoctorPatientServiceInterface::class, DoctorPatientService::class);
        $this->app->bind(PatientMedicalRecordRepositoryInterface::class, PatientMedicalRecordRepository::class);
        $this->app->bind(PatientMedicalRecordServiceInterface::class, PatientMedicalRecordService::class);
        $this->app->bind(DocumentViewInterface::class, DocumentService::class);
    }
}