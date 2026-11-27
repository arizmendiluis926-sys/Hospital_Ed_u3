<?php
class RepositoryDoctor extends Repository {
    public function __construct() { $this->table = "doctor"; }

    protected function toObject(array $row): Doctor {
        $obj = new Doctor();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setLicense($row["license"]);
        $obj->setSpecialtyId((int)$row["specialty_id"]);
        $obj->setPhone($row["phone"]);
        $obj->setEmail($row["email"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id"           => $object->getId(),
            "name"         => $object->getName(),
            "license"      => $object->getLicense(),
            "specialty_id" => $object->getSpecialtyId(),
            "phone"        => $object->getPhone(),
            "email"        => $object->getEmail(),
        ];
    }

    public function countBySpecialty(int $specialtyId): int {
        $rows = MyConnection::getInstance()
            ->query("SELECT COUNT(*) AS total FROM `{$this->table}` WHERE specialty_id = :id", ["id" => $specialtyId]);
        return (int)$rows[0]["total"];
    }
}
