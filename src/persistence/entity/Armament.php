<?php
class Armament
{
    private int $id = 0;
    private string $name = "";
    private string $caliber = "";
    private int $quantity = 0;
    private string $status = "";
    private int $unitId = 0;

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = trim($value); }
    public function getCaliber(): string { return $this->caliber; }
    public function setCaliber(string $value): void { $this->caliber = trim($value); }
    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $value): void { $this->quantity = $value; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status = trim($value); }
    public function getUnitId(): int { return $this->unitId; }
    public function setUnitId(int $value): void { $this->unitId = $value; }
}
