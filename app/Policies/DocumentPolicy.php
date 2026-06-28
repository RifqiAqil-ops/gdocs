<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    /**
     * Tentukan apakah user bisa melihat daftar dokumen.
     * Setiap user hanya melihat dokumen miliknya sendiri (dihandle di controller).
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Tentukan apakah user bisa melihat dokumen ini.
     */
    public function view(User $user, Document $document): bool
    {
        return $user->id === $document->created_by;
    }

    /**
     * Tentukan apakah user bisa membuat dokumen baru.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Tentukan apakah user bisa memperbarui dokumen ini.
     */
    public function update(User $user, Document $document): bool
    {
        return $user->id === $document->created_by;
    }

    /**
     * Tentukan apakah user bisa menghapus (trash) dokumen ini.
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->id === $document->created_by;
    }
}
