<?php
/* Entidad: Especialidad médica (reemplaza a "Degree" del proyecto base) */
class Specialty {
    private int $id = 0;
    private string $name = "";
    private string $description = "";

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description = $value; }

    public function toString(): string { return "[{$this->id}] {$this->name}"; }
}
