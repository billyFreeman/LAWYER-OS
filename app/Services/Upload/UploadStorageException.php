<?php

namespace App\Services\Upload;

use RuntimeException;

class UploadStorageException extends RuntimeException
{
    protected string $disk;
    protected string $path;
    protected array $context = [];

    public static function fromError(string $message, string $disk, string $path, array $context = []): self
    {
        $exception = new self($message);
        $exception->disk = $disk;
        $exception->path = $path;
        $exception->context = $context;
        return $exception;
    }

    public function getDisk(): string
    {
        return $this->disk;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getContext(): array
    {
        return $this->context;
    }
}
