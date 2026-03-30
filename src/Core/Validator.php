<?php

namespace App\Core;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function required(string $field, string $message = ''): self
    {
        if (empty($this->data[$field])) {
            $this->errors[$field] = $message ?: "{$field} alani zorunludur.";
        }
        return $this;
    }

    public function email(string $field, string $message = ''): self
    {
        if (!empty($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?: 'Gecerli bir email adresi giriniz.';
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $message = ''): self
    {
        if (!empty($this->data[$field]) && mb_strlen($this->data[$field]) < $min) {
            $this->errors[$field] = $message ?: "{$field} en az {$min} karakter olmalidir.";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $message = ''): self
    {
        if (!empty($this->data[$field]) && mb_strlen($this->data[$field]) > $max) {
            $this->errors[$field] = $message ?: "{$field} en fazla {$max} karakter olmalidir.";
        }
        return $this;
    }

    public function match(string $field, string $matchField, string $message = ''): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$matchField] ?? '')) {
            $this->errors[$field] = $message ?: 'Alanlar eslesmiyor.';
        }
        return $this;
    }

    public function in(string $field, array $values, string $message = ''): self
    {
        if (!empty($this->data[$field]) && !in_array($this->data[$field], $values)) {
            $this->errors[$field] = $message ?: 'Gecersiz deger.';
        }
        return $this;
    }

    public function numeric(string $field, string $message = ''): self
    {
        if (!empty($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?: "{$field} sayisal bir deger olmalidir.";
        }
        return $this;
    }

    public function unique(string $field, string $table, string $column, ?int $exceptId = null): self
    {
        if (!empty($this->data[$field])) {
            $db = Database::getInstance();
            $sql = "SELECT id FROM {$table} WHERE {$column} = ?";
            $params = [$this->data[$field]];

            if ($exceptId) {
                $sql .= " AND id != ?";
                $params[] = $exceptId;
            }

            if ($db->fetch($sql, $params)) {
                $this->errors[$field] = "Bu {$field} zaten kullanilmaktadir.";
            }
        }
        return $this;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !$this->passes();
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function getValue(string $field, mixed $default = null): mixed
    {
        return $this->data[$field] ?? $default;
    }
}
