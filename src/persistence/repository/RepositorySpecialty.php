<?php
class RepositorySpecialty extends Repository {
    public function __construct() { $this->table = "especialidades"; }

    protected function toObject(array $row): Specialty {
        $obj = new Specialty();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id"          => $object->getId(),
            "name"        => $object->getName(),
            "description" => $object->getDescription(),
        ];
    }
}
