<?php

namespace App\Filament\Concerns;

use Illuminate\Database\Eloquent\Model;

trait ReadOnlyForViewer
{
    protected static function isViewerUser(): bool
    {
        return auth()->user()?->isViewer() ?? false;
    }

    public static function canCreate(): bool
    {
        return ! static::isViewerUser();
    }

    public static function canEdit(Model $record): bool
    {
        return ! static::isViewerUser();
    }

    public static function canDelete(Model $record): bool
    {
        return ! static::isViewerUser();
    }

    public static function canDeleteAny(): bool
    {
        return ! static::isViewerUser();
    }

    public static function canForceDelete(Model $record): bool
    {
        return ! static::isViewerUser();
    }

    public static function canForceDeleteAny(): bool
    {
        return ! static::isViewerUser();
    }

    public static function canRestore(Model $record): bool
    {
        return ! static::isViewerUser();
    }

    public static function canRestoreAny(): bool
    {
        return ! static::isViewerUser();
    }

    public static function canReplicate(Model $record): bool
    {
        return ! static::isViewerUser();
    }

    public static function canReorder(): bool
    {
        return ! static::isViewerUser();
    }
}
