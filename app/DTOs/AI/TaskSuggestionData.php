<?php

namespace App\DTOs\AI;

/**
 * Immutable DTO representing a single AI-generated task suggestion.
 *
 * This is TEMPORARY state — never persisted until the lawyer
 * explicitly approves via acceptTask().
 *
 * Serializes cleanly to/from Livewire public array state.
 */
final class TaskSuggestionData
{
    public function __construct(
        public readonly string  $title,
        public readonly string  $description,
        public readonly string  $dueDate,         // Y-m-d string (safe for Livewire)
        public readonly string  $priority,         // low | medium | high (already normalized)
        public readonly float   $confidenceScore,  // 0.0 – 1.0
        public readonly string  $aiReasoning,
        public readonly bool    $isDuplicate,
        public readonly ?int    $existingTaskId,
    ) {}

    /**
     * Convert to plain array for Livewire public property serialization.
     */
    public function toArray(): array
    {
        return [
            'title'            => $this->title,
            'description'      => $this->description,
            'due_date'         => $this->dueDate,
            'priority'         => $this->priority,
            'confidence_score' => $this->confidenceScore,
            'ai_reasoning'     => $this->aiReasoning,
            'is_duplicate'     => $this->isDuplicate,
            'existing_task_id' => $this->existingTaskId,
            'added'            => false, // mutable UI state flag
        ];
    }

    /**
     * Re-hydrate from a Livewire array (for read-back if needed).
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title:           $data['title'],
            description:     $data['description'],
            dueDate:         $data['due_date'],
            priority:        $data['priority'],
            confidenceScore: (float) ($data['confidence_score'] ?? 0.8),
            aiReasoning:     $data['ai_reasoning'] ?? '',
            isDuplicate:     (bool) ($data['is_duplicate'] ?? false),
            existingTaskId:  $data['existing_task_id'] ?? null,
        );
    }
}
