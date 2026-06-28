<?php

namespace App\Events;

use App\Models\Document;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DocumentUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $uuid;
    public string $title;
    public ?string $content;
    public int $updatedBy;

    /**
     * Create a new event instance.
     */
    public function __construct(Document $document, int $updatedBy)
    {
        $this->uuid      = $document->uuid;
        $this->title     = $document->title;
        $this->content   = $document->content;
        $this->updatedBy = $updatedBy;
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('documents.' . $this->uuid),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'document.updated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'uuid'       => $this->uuid,
            'title'      => $this->title,
            'content'    => $this->content,
            'updated_by' => $this->updatedBy,
        ];
    }
}
