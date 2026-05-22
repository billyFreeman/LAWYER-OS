<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'priority'    => $this->priority,
            'status'      => $this->status,
            'due_date'    => $this->due_date?->toDateTimeString(),
            'reminded_at' => $this->reminded_at?->toDateTimeString(),
            
            'assigned_to' => $this->whenLoaded('assignee', fn () => [
                'id'    => $this->assignee->id,
                'name'  => $this->assignee->name,
                'email' => $this->assignee->email,
            ]),
            
            'case' => $this->whenLoaded('legalCase', fn () => [
                'id'    => $this->legalCase->id,
                'title' => $this->legalCase->title,
            ]),

            'activities' => $this->whenLoaded('activities', fn () => $this->activities->map(fn($activity) => [
                'id' => $activity->id,
                'action' => $activity->action,
                'properties' => $activity->properties,
                'user_id' => $activity->user_id,
                'created_at' => $activity->created_at->toDateTimeString(),
            ])),

            'created_at'  => $this->created_at->toDateTimeString(),
            'updated_at'  => $this->updated_at->toDateTimeString(),
        ];
    }
}
