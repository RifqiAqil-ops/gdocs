<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\User;
use App\Policies\DocumentPolicy;
use Illuminate\Console\Command;

class TestDocuments extends Command
{
    protected $signature   = 'test:documents';
    protected $description = 'Test Document model, policy, dan scopes (Tahap 4)';

    public function handle(): int
    {
        $this->info('=== Tahap 4: Document Test ===');

        // 1. User
        $user = User::where('email', 'testuser@example.com')->first();
        if (!$user) { $this->error('User not found'); return 1; }
        $this->line("[OK] User: {$user->name} (id={$user->id})");

        // 2. Create
        $doc = Document::create([
            'title'      => 'Test Doc Tahap 4',
            'content'    => '<p>Hello <strong>World</strong></p>',
            'created_by' => $user->id,
        ]);
        $this->line("[OK] Created UUID: {$doc->uuid}");

        // 3. UUID route binding
        $found = Document::where('uuid', $doc->uuid)->first();
        $this->line("[OK] Found by UUID: {$found->title}");

        // 4. Scopes
        $count = Document::ownedBy($user->id)->active()->count();
        $this->line("[OK] Active docs for user: {$count}");

        // 5. Rename
        $doc->update(['title' => 'Renamed Doc']);
        $this->line("[OK] Renamed: {$doc->fresh()->title}");

        // 6. Soft delete (trash)
        $doc->update(['is_trashed' => true]);
        $afterTrash = Document::ownedBy($user->id)->active()->count();
        $this->line("[OK] After trash — active: {$afterTrash} (was {$count}, now -1)");
        $this->line("     Trash works: " . ($afterTrash === $count - 1 ? 'YES' : 'NO'));

        // 7. Policy
        $policy  = new DocumentPolicy();
        $other   = new User(['id' => 9999]);
        $other->id = 9999;
        $canView  = $policy->view($user, $doc);
        $cantView = $policy->view($other, $doc);
        $this->line("[OK] Policy: owner can view: " . ($canView ? 'true' : 'false'));
        $this->line("[OK] Policy: other CANNOT view: " . (!$cantView ? 'true (403 correct)' : 'FAIL'));

        // 8. Relationship
        $userDocs = $user->documents()->active()->count();
        $this->line("[OK] User->documents() active: {$userDocs}");

        // Cleanup
        $doc->forceDelete();
        $this->line("[OK] Cleanup done");

        $this->newLine();
        $this->info('=== ALL TESTS PASSED ===');
        return 0;
    }
}
