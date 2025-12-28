<?php

namespace App\Traits;

trait WithToast
{
    /**
     * Dispatch a success toast notification
     */
    public function toastSuccess(string $message, int $duration = 3000): void
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $message,
            'duration' => $duration,
        ]);
    }

    /**
     * Dispatch an error toast notification
     */
    public function toastError(string $message, int $duration = 4000): void
    {
        $this->dispatch('notify', [
            'type' => 'error',
            'message' => $message,
            'duration' => $duration,
        ]);
    }

    /**
     * Dispatch a warning toast notification
     */
    public function toastWarning(string $message, int $duration = 3500): void
    {
        $this->dispatch('notify', [
            'type' => 'warning',
            'message' => $message,
            'duration' => $duration,
        ]);
    }

    /**
     * Dispatch an info toast notification
     */
    public function toastInfo(string $message, int $duration = 3000): void
    {
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => $message,
            'duration' => $duration,
        ]);
    }
}
