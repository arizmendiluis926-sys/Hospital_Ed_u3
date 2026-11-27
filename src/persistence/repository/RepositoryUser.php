<?php
class RepositoryUser extends Repository {
    public function __construct() { $this->table = "users"; }

    protected function toObject(array $row): User {
        $obj = new User();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setPhone($row["phone"]);
        $obj->setEmail($row["email"]);
        $obj->setPassword($row["password"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id"       => $object->getId(),
            "name"     => $object->getName(),
            "phone"    => $object->getPhone(),
            "email"    => $object->getEmail(),
            "password" => $object->getPassword(),
        ];
    }

    public function getByEmail(string $email): ?User {
        $rows = MyConnection::getInstance()
            ->query("SELECT * FROM `{$this->table}` WHERE email = :email", ["email" => $email]);
        return $rows ? $this->toObject($rows[0]) : null;
    }
}
