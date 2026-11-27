<?php
/* Entidad: Doctor (pertenece a una Especialidad) */
class Doctor {
    private int $id = 0;
    private string $name = "";
    private string $license = "";      // cédula profesional
    private int $specialtyId = 0;
    private string $phone = "";
    private string $email = "";

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }
    public function getLicense(): string { return $this->license; }
    public function setLicense(string $value): void { $this->license = $value; }
    public function getSpecialtyId(): int { return $this->specialtyId; }
    public function setSpecialtyId(int $value): void { $this->specialtyId = $value; }
    public function getPhone(): string { return $this->phone; }
    public function setPhone(string $value): void { $this->phone = $value; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $value): void { $this->email = $value; }

    public function toString(): string { return "[{$this->id}] {$this->name}"; }
}
