<?php
class MilitaryUnit
{
    private int $id = 0;
    private string $name = "";
    private string $location = "";
    private string $type = "";
    private string $status = "";
    private string $description = "";

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = trim($value); }
    public function getLocation(): string { return $this->location; }
    public function setLocation(string $value): void { $this->location = trim($value); }
    public function getType(): string { return $this->type; }
    public function setType(string $value): void { $this->type = trim($value); }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status = trim($value); }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description = trim($value); }
}
