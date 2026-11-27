<?php
class RepositoryMilitaryUnit extends Repository
{
    public function __construct() { $this->table = "military_unit"; }

    protected function toObject($row): MilitaryUnit
    {
        $object = new MilitaryUnit();
        $object->setId((int)$row["id"]);
        $object->setName($row["name"]);
        $object->setLocation($row["location"]);
        $object->setType($row["type"]);
        $object->setStatus($row["status"]);
        $object->setDescription($row["description"]);
        return $object;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "location" => $object->getLocation(),
            "type" => $object->getType(),
            "status" => $object->getStatus(),
            "description" => $object->getDescription()
        ];
    }
}
