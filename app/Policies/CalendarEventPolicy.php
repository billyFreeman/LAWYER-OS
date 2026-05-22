<?php

namespace App\Policies;

use App\Models\CalendarEvent;
use App\Models\User;

class CalendarEventPolicy extends BasePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }

    public function view(User $user, CalendarEvent $event): bool
    {
        return $this->isSameTenant($user, $event);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }

    public function update(User $user, CalendarEvent $event): bool
    {
        return $this->isSameTenant($user, $event)
            && $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }

    public function delete(User $user, CalendarEvent $event): bool
    {
        return $this->isSameTenant($user, $event)
            && $user->hasRole(['admin']);
    }

    public function complete(User $user, CalendarEvent $event): bool
    {
        // Assigned lawyer or admin can mark complete
        return $this->isSameTenant($user, $event)
            && ($user->hasRole(['admin']) || $event->assigned_to === $user->id);
    }

    public function addNote(User $user, CalendarEvent $event): bool
    {
        return $this->isSameTenant($user, $event)
            && $user->hasRole(['admin', 'lawyer', 'paralegal']);
    }
}
