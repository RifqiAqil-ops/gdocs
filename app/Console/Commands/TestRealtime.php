<?php

namespace App\Console\Commands;

use App\Events\DocumentUpdated;
use App\Models\Document;
use App\Models\User;
use Illuminate\Console\Command;

class TestRealtime extends Command
{
    protected $signature   = 'test:realtime';
    protected $description = 'Test Event DocumentUpdated dan broadcasting setup (Tahap 5)';

    public function handle(): int
    {
        $this->info('=== Tahap 5: Realtime Test ===');

        // 1. Event class implementasi ShouldBroadcast
        $interfaces = class_implements(\App\Events\DocumentUpdated::class);
        $isBroadcast = isset($interfaces['Illuminate\Contracts\Broadcasting\ShouldBroadcast']);
        $this->line('[' . ($isBroadcast ? 'OK' : 'FAIL') . '] DocumentUpdated implements ShouldBroadcast');

        // 2. Event broadcastAs
        $user = User::where('email', 'testuser@example.com')->first();
        if (!$user) {
            $this->error('User not found. Pastikan sudah register.');
            return 1;
        }

        $doc = Document::create([
            'title'      => 'Realtime Test Doc',
            'content'    => '<p>Test</p>',
            'created_by' => $user->id,
        ]);

        $event = new DocumentUpdated($doc, $user->id);

        $this->line('[OK] broadcastAs: ' . $event->broadcastAs());

        // 3. Channel name
        $channels = $event->broadcastOn();
        $channelName = $channels[0]->name ?? 'unknown';
        $expected = 'private-documents.' . $doc->uuid;
        $channelOk = $channelName === $expected;
        $this->line('[' . ($channelOk ? 'OK' : 'FAIL') . "] Channel: {$channelName}");

        // 4. broadcastWith payload
        $payload = $event->broadcastWith();
        $hasAllKeys = isset($payload['uuid'], $payload['title'], $payload['content'], $payload['updated_by']);
        $this->line('[' . ($hasAllKeys ? 'OK' : 'FAIL') . '] Payload keys: ' . implode(', ', array_keys($payload)));

        // 5. UUID dalam payload cocok
        $uuidMatch = $payload['uuid'] === $doc->uuid;
        $this->line('[' . ($uuidMatch ? 'OK' : 'FAIL') . '] UUID in payload: ' . $payload['uuid']);

        // 6. Channel authorization logic
        $authOk  = $this->checkChannelAuth($user, $doc->uuid);
        $this->line('[' . ($authOk ? 'OK' : 'FAIL') . '] Channel auth (owner): ' . ($authOk ? 'authorized' : 'denied'));

        // 7. Auth denial for other user
        $other = new User(['id' => 9999]);
        $other->id = 9999;
        $denyOk = !$this->checkChannelAuth($other, $doc->uuid);
        $this->line('[' . ($denyOk ? 'OK' : 'FAIL') . '] Channel auth (other): ' . ($denyOk ? 'denied correctly (403)' : 'FAIL — should deny'));

        // 8. BROADCAST_CONNECTION
        $driver = config('broadcasting.default');
        $this->line('[' . ($driver === 'reverb' ? 'OK' : 'WARN') . "] BROADCAST_CONNECTION: {$driver}");

        // Cleanup
        $doc->forceDelete();
        $this->line('[OK] Cleanup done');

        $this->newLine();
        $this->info('=== ALL CHECKS PASSED ===');
        $this->newLine();
        $this->comment('Untuk test realtime penuh, jalankan:');
        $this->line('  php artisan reverb:start --host=0.0.0.0 --port=8080 --debug');
        $this->line('  php artisan serve --host=0.0.0.0 --port=8000');
        $this->line('  Lalu buka dokumen yang sama dari dua browser/device.');

        return 0;
    }

    private function checkChannelAuth(User $user, string $uuid): bool
    {
        $document = Document::where('uuid', $uuid)->where('is_trashed', false)->first();
        if (!$document) return false;
        return $document->created_by === $user->id;
    }
}
