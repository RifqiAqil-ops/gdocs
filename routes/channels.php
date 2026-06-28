<?php

use App\Models\Document;
use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Di sini kita mendefinisikan authorization untuk setiap channel.
| Callback harus return true agar user diizinkan join, false/403 untuk menolak.
|
*/

// Default: Notifikasi per-user (Laravel default)
Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// =========================================================
// Private Channel: documents.{uuid}
//
// Hanya user yang merupakan PEMILIK dokumen yang boleh join.
// Ini mencegah user lain mendengarkan perubahan dokumen milik orang lain.
// =========================================================
Broadcast::channel('documents.{uuid}', function ($user, string $uuid) {
    $document = Document::where('uuid', $uuid)
        ->where('is_trashed', false)
        ->first();

    if (!$document) {
        return false;
    }

    // Hanya pemilik yang boleh join
    return $document->created_by === $user->id;
});
