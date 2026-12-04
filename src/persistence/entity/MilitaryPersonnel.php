<?php
class MilitaryPersonnel
{
    private int $id;
    private string $name;
    private string $rank;
    private string $specialty;
    private string $status;
    private int $unitId;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->rank = "";
        $this->specialty = "";
        $this->status = "";
        $this->unitId = 0;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }
    public function getRank(): string { return $this->rank; }
    public function setRank(string $value): void { $this->rank = $value; }
    public function getSpecialty(): string { return $this->specialty; }
    public function setSpecialty(string $value): void { $this->specialty = $value; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status = $value; }
    public function getUnitId(): int { return $this->unitId; }
    public function setUnitId(int $value): void { $this->unitId = $value; }
}
