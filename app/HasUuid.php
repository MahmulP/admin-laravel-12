<?php

namespace App;

use Illuminate\Support\Str;

trait HasUuid
{
    /**
     * Boot the trait and add creating event listener.
     */
    protected static function bootHasUuid()
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getUuidColumn()})) {
                $model->{$model->getUuidColumn()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the name of the UUID column.
     *
     * @return string
     */
    public function getUuidColumn()
    {
        return property_exists($this, 'uuidColumn') ? $this->uuidColumn : 'uuid';
    }
}
