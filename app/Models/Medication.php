<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Collection;

class Medication extends Model
{
    protected $fillable = [
        'name',
        'description',
        'brand_name',
        'generic_name',
        'manufacturer',
        'drug_class',
        'indications',
        'contraindications',
        'dosage_form',
        'dosage_strength',
        'dosage_instructions',
        'route',
        'side_effects',
        'warnings',
        'drug_interactions',
        'storage_instructions',
        'prescription_required'
    ];
    
    protected $casts = [
        'prescription_required' => 'boolean'
    ];
    public function allergies()
    {
        return $this->belongsToMany(Allergy::class, 'allergy_medications');
    }
    
    protected $dateFormat = 'U';
    
    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
    
    public function getId()
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->attributes['name'];
    }

    public function setName(string $name): static
    {
        $this->setAttribute('name', $name);
        return $this;
    }

    public function setDescription(string $description = null): static
    {
        $this->setAttribute('description', $description);
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->attributes['description']?? '';
    }

    public function getBrandName(): string 
    { 
        return $this->attributes['brand_name']?? '';
    }
    public function getGenericName(): string
    {
        return $this->generic_name ?? '';
    }
    public function getManufacturer(): string 
    { 
        return $this->attributes['manufacturer']?? '';
    }
    public function getDrugClass(): string 
    { 
        return $this->attributes['drug_class']?? '';
    }
    public function getIndications(): string 
    { 
        return $this->attributes['indications']?? '';
    }
    public function getContraindications(): string 
    { 
        return $this->attributes['contraindications']?? '';
    }
    public function getDosageForm(): string 
    { 
        return $this->attributes['dosage_form']?? '';
    }
    public function getDosageStrength(): string 
    { 
        return $this->attributes['dosage_strength']?? '';
    }
    public function getDosageInstructions(): string 
    { 
        return $this->attributes['dosage_instructions']?? '';
    }
    public function getRoute(): string 
    { 
        return $this->attributes['route']?? '';
    }
    public function getSideEffects(): string 
    { 
        return $this->attributes['side_effects']?? '';
    }
    public function getWarnings(): string 
    { 
        return $this->attributes['warnings']?? '';
    }
    public function getDrugInteractions(): string 
    { 
        return $this->attributes['drug_interactions']?? '';
    }
    public function getStorageInstructions(): string 
    { 
        return $this->attributes['storage_instructions']?? '';
    }
    public function isPrescriptionRequired(): bool { return $this->attributes['prescription_required']; }

    public function setBrandName(string $brandName): static
    {
        $this->setAttribute('brand_name', $brandName);
        return $this;
    }

    public function setGenericName(string $genericName): static
    {
        $this->setAttribute('generic_name', $genericName);
        return $this;
    }

    public function setManufacturer(string $manufacturer): static
    {
        $this->setAttribute('manufacturer', $manufacturer);
        return $this;
    }

    public function setDrugClass(string $drugClass): static
    {
        $this->setAttribute('drug_class', $drugClass);
        return $this;
    }

    public function setIndications(string $indications): static
    {
        $this->setAttribute('indications', $indications);
        return $this;
    }

    public function setContraindications(string $contraindications): static
    {
        $this->setAttribute('contraindications', $contraindications);
        return $this;
    }

    public function setDosageForm(string $dosageForm): static
    {
        $this->setAttribute('dosage_form', $dosageForm);
        return $this;
    }

    public function setDosageStrength(string $dosageStrength): static
    {
        $this->setAttribute('dosage_strength', $dosageStrength);
        return $this;
    }

    public function setDosageInstructions(string $dosageInstructions): static
    {
        $this->setAttribute('dosage_instructions', $dosageInstructions);
        return $this;
    }

    public function setRoute(string $route): static
    {
        $this->setAttribute('route', $route);
        return $this;
    }

    public function setSideEffects(string $sideEffects): static
    {
        $this->setAttribute('side_effects', $sideEffects);
        return $this;
    }

    public function setWarnings(string $warnings): static
    {
        $this->setAttribute('warnings', $warnings);
        return $this;
    }

    public function setDrugInteractions(string $drugInteractions): static
    {
        $this->setAttribute('drug_interactions', $drugInteractions);
        return $this;
    }

    public function setStorageInstructions(string $storageInstructions): static
    {
        $this->setAttribute('storage_instructions', $storageInstructions);
        return $this;
    }

    public function setPrescriptionRequired(bool $prescriptionRequired): static
    {
        $this->setAttribute('prescription_required', $prescriptionRequired);
        return $this;
    }

    public function searchByName(string $query): Collection
    {
        return Medication::where(function($q) use ($query) {
            $q->where('name', 'LIKE', "%{$query}%")
              ->orWhere('brand_name', 'LIKE', "%{$query}%")
              ->orWhere('generic_name', 'LIKE', "%{$query}%");
        })->get();
    }
}
