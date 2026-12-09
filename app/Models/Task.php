<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = ['title', 'subject', 'due', 'priority', 'notes', 'done'];

    protected function casts(): array
    {
        return ['due' => 'date', 'done' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plannerData(): array
    {
        return [
            'id' => (string) $this->id,
            'title' => $this->title,
            'subject' => $this->subject,
            'due' => $this->due->format('Y-m-d'),
            'priority' => $this->priority,
            'done' => $this->done,
            'notes' => $this->notes ?? '',
        ];
    }
}
