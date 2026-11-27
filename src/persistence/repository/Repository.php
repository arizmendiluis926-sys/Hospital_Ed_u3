<?php
/* Repositorio base: operaciones CRUD genéricas con consultas preparadas.
   Las clases hijas definen la tabla y cómo convertir fila <-> objeto. */
abstract class Repository {
    protected string $table;

    public function getAll(): array {
        try {
            $rows = MyConnection::getInstance()->query("SELECT * FROM `{$this->table}` ORDER BY id");
            return array_map(fn($row) => $this->toObject($row), $rows);
        } catch (Exception $ex) {
            $this->logError("getAll", $ex);
            throw $ex;
        }
    }

    public function getById(int $id): ?object {
        try {
            $rows = MyConnection::getInstance()
                ->query("SELECT * FROM `{$this->table}` WHERE id = :id", ["id" => $id]);
            return $rows ? $this->toObject($rows[0]) : null;
        } catch (Exception $ex) {
            $this->logError("getById", $ex);
            throw $ex;
        }
    }

    /** Inserta si id = 0; actualiza si el id ya existe. */
    public function save($object): bool {
        try {
            $data = $this->toArray($object);
            $id = (int)$data["id"];
            unset($data["id"]);

            if ($id === 0) {
                $cols = implode(",", array_map(fn($c) => "`$c`", array_keys($data)));
                $marks = implode(",", array_map(fn($c) => ":$c", array_keys($data)));
                $sql = "INSERT INTO `{$this->table}` ($cols) VALUES ($marks)";
            } else {
                $set = implode(",", array_map(fn($c) => "`$c` = :$c", array_keys($data)));
                $sql = "UPDATE `{$this->table}` SET $set WHERE id = :id";
                $data["id"] = $id;
            }
            MyConnection::getInstance()->execute($sql, $data);
            return true;
        } catch (Exception $ex) {
            $this->logError("save", $ex);
            throw $ex;
        }
    }

    public function delete(int $id): bool {
        try {
            $n = MyConnection::getInstance()
                ->execute("DELETE FROM `{$this->table}` WHERE id = :id", ["id" => $id]);
            return $n > 0;
        } catch (Exception $ex) {
            $this->logError("delete", $ex);
            throw $ex;
        }
    }

    protected function logError(string $method, Exception $ex): void {
        SimpleLogger::getInstance()->error("Error en $method", [
            "error" => $ex->getMessage(), "clase" => get_class($this)
        ]);
    }

    /** fila (array) -> objeto */
    abstract protected function toObject(array $row): object;
    /** objeto -> array asociativo columna => valor */
    abstract protected function toArray(object $object): array;
}
