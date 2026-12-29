<?php

namespace App\Models;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactSubject;
use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['subject', 'name', 'organization', 'email', 'phone', 'message'])]
class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subject' => ContactSubject::class,
            'read_at' => 'datetime',
            'handled_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, ContactMessageStatus $status): void
    {
        match ($status) {
            ContactMessageStatus::Unread => $query->whereNull('read_at'),
            ContactMessageStatus::Read => $query->whereNotNull('read_at')->whereNull('handled_at'),
            ContactMessageStatus::Handled => $query->whereNotNull('handled_at'),
        };
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $query->whereAny(['name', 'organization', 'email', 'message'], 'like', '%'.$term.'%');
    }

    public function status(): ContactMessageStatus
    {
        return match (true) {
            $this->read_at === null => ContactMessageStatus::Unread,
            $this->handled_at === null => ContactMessageStatus::Read,
            default => ContactMessageStatus::Handled,
        };
    }

    public function moveTo(ContactMessageStatus $status): void
    {
        $this->read_at = $status === ContactMessageStatus::Unread ? null : ($this->read_at ?? now());
        $this->handled_at = $status === ContactMessageStatus::Handled ? ($this->handled_at ?? now()) : null;
        $this->save();
    }
}
