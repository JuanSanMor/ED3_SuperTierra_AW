<?php
class RepositoryMilitaryPersonnel extends Repository
{
    public function __construct()
    {
        $this->table = "military_personnel";
    }

    protected function toObject($row): MilitaryPersonnel
    {
        $personnel = new MilitaryPersonnel();
        $personnel->setId((int)$row["id"]);
        $personnel->setName($row["name"]);
        $personnel->setRank($row["military_rank"]);
        $personnel->setSpecialty($row["specialty"]);
        $personnel->setStatus($row["status"]);
        $personnel->setUnitId((int)$row["unit_id"]);
        return $personnel;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "military_rank" => $object->getRank(),
            "specialty" => $object->getSpecialty(),
            "status" => $object->getStatus(),
            "unit_id" => $object->getUnitId()
        ];
    }
}
