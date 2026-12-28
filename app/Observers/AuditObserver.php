<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AuditObserver
{
    /** Kolom yang tidak dicatat di changes. */
    private const EXCLUDED = ['id', 'created_at', 'updated_at', 'deleted_at'];

    public function created(Model $model): void
    {
        $this->write($model, 'created', $this->snapshot($model, asNew: true));
    }

    public function updated(Model $model): void
    {
        $changes = [];

        foreach (array_keys($model->getChanges()) as $column) {
            if (! in_array($column, self::EXCLUDED, true)) {
                $changes[$column] = [
                    'old' => $model->getOriginal($column),
                    'new' => $model->getAttribute($column),
                ];
            }
        }

        // restore() juga memicu "updated", tetapi hanya deleted_at yang berubah
        if ($changes !== []) {
            $this->write($model, 'updated', $changes);
        }
    }

    public function deleted(Model $model): void
    {
        $this->write($model, 'deleted', $this->snapshot($model, asNew: false));
    }

    public function restored(Model $model): void
    {
        $this->write($model, 'restored', $this->snapshot($model, asNew: true));
    }

    /** Semua kolom: sebagai nilai baru (created, restored) atau nilai lama (deleted). */
    private function snapshot(Model $model, bool $asNew): array
    {
        $changes = [];

        foreach (array_keys($model->getAttributes()) as $column) {
            if (! in_array($column, self::EXCLUDED, true)) {
                $value = $model->getAttribute($column);
                $changes[$column] = $asNew
                    ? ['old' => null, 'new' => $value]
                    : ['old' => $value, 'new' => null];
            }
        }

        return $changes;
    }

    private function write(Model $model, string $action, array $changes): void
    {
        $entity = strtolower(class_basename($model));

        Log::channel('audit')->info("{$entity}.{$action}", [
            'user_id' => auth('api')->id(),
            'id' => $model->getKey(),
            'changes' => $changes,
        ]);
    }
}
