<?php 

namespace App\Http\Controllers\Medication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Medication\CreateMedicationRequest;
use App\Interfaces\PrescriptionRepositoryInterface;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class CreateMedicationController extends Controller
{
    public function __construct(private readonly PrescriptionRepositoryInterface $prescriptionRepository)
    {}
    
    public function __invoke(CreateMedicationRequest $request): JsonResponse
    {
        try {
            $data = $this->getMedicationData($request);

            $medication = $this->prescriptionRepository->createMedication($data['name'],$data['description'],$data['brand_name'],$data['generic_name'],$data['manufacturer'],$data['drug_class'],$data['indications'],$data['contraindications'],$data['dosage_form'],$data['dosage_strength'],$data['dosage_instructions'],$data['route'],$data['side_effects'],$data['warnings'],$data['drug_interactions'],$data['storage_instructions'],$data['prescription_required']);
            
            return ApiResponseClass::sendResponse($medication,trans('messages.admin.medication_created'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'));
        }
    }

    protected function getMedicationData(CreateMedicationRequest $request): array
    {
        return [
            'name'                  => $request->input('name'),
            'description'           => $request->input('description'),
            'brand_name'            => $request->input('brand_name'),
            'generic_name'          => $request->input('generic_name'),
            'manufacturer'          => $request->input('manufacturer'),
            'drug_class'            => $request->input('drug_class'),
            'indications'           => $request->input('indications'),
            'contraindications'     => $request->input('contraindications'),
            'dosage_form'           => $request->input('dosage_form'),
            'dosage_strength'       => $request->input('dosage_strength'),
            'dosage_instructions'   => $request->input('dosage_instructions'),
            'route'                 => $request->input('route'),
            'side_effects'          => $request->input('side_effects'),
            'warnings'              => $request->input('warnings'),
            'drug_interactions'     => $request->input('drug_interactions'),
            'storage_instructions'  => $request->input('storage_instructions'),
            'prescription_required' => $request->boolean('prescription_required'),
        ];
    }
}
