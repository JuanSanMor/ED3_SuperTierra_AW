<?php
class Mission
{
    private int $id;
    private string $name;
    private string $description;
    private string $location;
    private string $status;
    private string $startDate;
    private string $endDate;
    private int $unitId;

    public function __construct()
    {
        $this->id = 0;
        $this->name = "";
        $this->description = "";
        $this->location = "";
        $this->status = "";
        $this->startDate = "";
        $this->endDate = "";
        $this->unitId = 0;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description = $value; }
    public function getLocation(): string { return $this->location; }
    public function setLocation(string $value): void { $this->location = $value; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status = $value; }
    public function getStartDate(): string { return $this->startDate; }
    public function setStartDate(string $value): void { $this->startDate = $value; }
    public function getEndDate(): string { return $this->endDate; }
    public function setEndDate(string $value): void { $this->endDate = $value; }
    public function getUnitId(): int { return $this->unitId; }
    public function setUnitId(int $value): void { $this->unitId = $value; }
}
