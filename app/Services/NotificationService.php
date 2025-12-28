<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    /**
     * Create a notification for a user
     */
    public function create(
        int $userId,
        string $type,
        string $title,
        string $message,
        ?string $url = null,
        ?string $icon = null,
        ?array $data = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'url' => $url,
            'icon' => $icon,
            'data' => $data,
            'is_read' => false,
        ]);
    }

    /**
     * Create notification when ticket is assigned to engineer
     */
    public function notifyTicketAssigned($ticket, $engineerId): void
    {
        $this->create(
            userId: $engineerId,
            type: 'ticket_assigned',
            title: 'Tiket Baru Ditugaskan',
            message: "Anda mendapat tugas tiket {$ticket->ticket_number}",
            url: route('tickets.show', $ticket->id),
            icon: 'ticket',
            data: [
                'ticket_id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'priority' => $ticket->priority,
            ]
        );
    }

    /**
     * Create notification when budget request is submitted
     */
    public function notifyBudgetRequest($budgetRequest, $adminIds): void
    {
        foreach ($adminIds as $adminId) {
            $this->create(
                userId: $adminId,
                type: 'budget_request',
                title: 'Request Budget Baru',
                message: "Budget request {$budgetRequest->request_number} menunggu approval",
                url: route('admin.budget.confirmation.show', $budgetRequest->id),
                icon: 'currency-dollar',
                data: [
                    'budget_request_id' => $budgetRequest->id,
                    'request_number' => $budgetRequest->request_number,
                    'amount' => $budgetRequest->estimasi_biaya,
                ]
            );
        }
    }

    /**
     * Create notification when budget is transferred
     */
    public function notifyBudgetTransfer($transfer, $engineerId): void
    {
        $this->create(
            userId: $engineerId,
            type: 'budget_transfer',
            title: 'Transfer Dana Diterima',
            message: "Anda menerima transfer dana Rp " . number_format($transfer->jumlah, 0, ',', '.'),
            url: route('budget-transfers.show', $transfer->id),
            icon: 'banknotes',
            data: [
                'transfer_id' => $transfer->id,
                'transfer_number' => $transfer->transfer_number,
                'amount' => $transfer->jumlah,
            ]
        );
    }

    /**
     * Get unread notifications for a user
     */
    public function getUnread(int $userId, int $limit = 10)
    {
        return Notification::forUser($userId)
            ->unread()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Get unread count for a user
     */
    public function getUnreadCount(int $userId): int
    {
        return Notification::forUser($userId)->unread()->count();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId): void
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
        }
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead(int $userId): void
    {
        Notification::forUser($userId)
            ->unread()
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}
