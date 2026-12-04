<?php
class RepositoryMission extends Repository
{
    public function __construct()
    {
        $this->table = "mission";
    }

    protected function toObject($row): Mission
    {
        $mission = new Mission();
        $mission->setId((int)$row["id"]);
        $mission->setName($row["name"]);
        $mission->setDescription($row["description"]);
        $mission->setLocation($row["location"]);
        $mission->setStatus($row["status"]);
        $mission->setStartDate($row["start_date"]);
        $mission->setEndDate($row["end_date"]);
        $mission->setUnitId((int)$row["unit_id"]);
        return $mission;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "description" => $object->getDescription(),
            "location" => $object->getLocation(),
            "status" => $object->getStatus(),
            "start_date" => $object->getStartDate(),
            "end_date" => $object->getEndDate(),
            "unit_id" => $object->getUnitId()
        ];
    }
}
