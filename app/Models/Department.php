<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTimeInterface;

class Department extends Model
{
    protected $fillable = ['name', 'block_id'];

    public function block()
    {
        return $this->belongsTo(Block::class);
    }

    public function assistants()
    {
        return $this->hasMany(Assistant::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function doctors()
    {
        return $this->belongsToMany(Doctor::class, 'department_doctor')
            ->using(DepartmentDoctor::class)
            ->withPivot('is_active');
    }

    public function getId(): string
    {
        return (string) $this->getAttribute('id');
    }

    public function getName(): string
    {
        return $this->getAttribute('name');
    }

    public function getBlockId(): string
    {
        return (string) $this->getAttribute('block_id');
    }

    public function setName(string $name): self
    {
        $this->setAttribute('name', $name);
        return $this;
    }

    public function setBlockId(string $blockId): self
    {
        $this->setAttribute('block_id', $blockId);
        return $this;
    }

    protected $dateFormat = 'U';

    protected function serializeDate(DateTimeInterface $date): int|string
    {
        return $date->getTimestamp();
    }
}