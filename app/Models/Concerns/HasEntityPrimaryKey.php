<?php

namespace App\Models\Concerns;

trait HasEntityPrimaryKey
{
    /**
     * Preserve the legacy model property while the database uses a named primary key.
     */
    public function getIdAttribute(mixed $value = null): mixed
    {
        return $this->attributes[$this->getKeyName()] ?? $value;
    }
}
