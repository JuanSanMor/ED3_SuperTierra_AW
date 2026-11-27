<?php
class RepositoryArmament extends Repository
{
    public function __construct() { $this->table = "armament"; }

    protected function toObject($row): Armament
    {
        $object = new Armament();
        $object->setId((int)$row["id"]);
        $object->setName($row["name"]);
        $object->setCaliber($row["caliber"]);
        $object->setQuantity((int)$row["quantity"]);
        $object->setStatus($row["status"]);
        $object->setUnitId((int)$row["unit_id"]);
        return $object;
    }

    protected function toArray($object): array
    {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "caliber" => $object->getCaliber(),
            "quantity" => $object->getQuantity(),
            "status" => $object->getStatus(),
            "unit_id" => $object->getUnitId()
        ];
    }
}
