<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $waGatewayUrl;
    protected $delayBetweenMessages = 10; // Default delay 10 seconds
    protected $notificationService;

    public function __construct()
    {
        $this->waGatewayUrl = env('APP_WA_URL');
        $this->notificationService = new NotificationService();
    }

    /**
     * Send WhatsApp message
     */
    public function sendMessage(string $phoneNumber, string $message, bool $withDelay = false): array
    {
        try {
            // Add delay if requested
            if ($withDelay) {
                sleep($this->delayBetweenMessages);
            }

            // Format phone number (remove leading 0, add 62)
            $phoneNumber = $this->formatPhoneNumber($phoneNumber);

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $this->waGatewayUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => [
                    'message' => $message,
                    'to' => $phoneNumber,
                ],
            ]);

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $err = curl_error($curl);
            curl_close($curl);

            if ($err) {
                Log::error('WhatsApp send error', [
                    'error' => $err,
                    'phone' => $phoneNumber,
                ]);

                return [
                    'success' => false,
                    'error' => $err,
                ];
            }

            Log::info('WhatsApp message sent', [
                'phone' => $phoneNumber,
                'http_code' => $httpCode,
            ]);

            return [
                'success' => $httpCode >= 200 && $httpCode < 300,
                'response' => $response,
                'http_code' => $httpCode,
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp send exception', [
                'error' => $e->getMessage(),
                'phone' => $phoneNumber,
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Send multiple WhatsApp messages with delay
     */
    public function sendBulkMessages(array $recipients): array
    {
        $results = [];
        $isFirst = true;

        foreach ($recipients as $index => $recipient) {
            $phoneNumber = $recipient['phone'];
            $message = $recipient['message'];

            // Add delay for all messages except the first one
            $withDelay = !$isFirst;
            $result = $this->sendMessage($phoneNumber, $message, $withDelay);

            $results[] = [
                'phone' => $phoneNumber,
                'success' => $result['success'],
            ];

            $isFirst = false;
        }

        return $results;
    }

    /**
     * Format phone number to WhatsApp format (62xxx)
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove spaces, dashes, and other characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Remove leading 0
        if (substr($phoneNumber, 0, 1) === '0') {
            $phoneNumber = substr($phoneNumber, 1);
        }

        // Add country code if not present
        if (substr($phoneNumber, 0, 2) !== '62') {
            $phoneNumber = '62' . $phoneNumber;
        }

        return $phoneNumber;
    }

    /**
     * Send notification when admin assigns ticket to engineer
     */
    public function notifyTicketAssignment($ticket, $engineer)
    {
        // Create in-app notification
        $this->notificationService->notifyTicketAssigned($ticket, $engineer->id);

        // Send WhatsApp message
        $message = "*🎫 TIKET BARU DITUGASKAN*\n\n";
        $message .= "Halo *{$engineer->name}*,\n\n";
        $message .= "Anda mendapat tugas tiket baru:\n";
        $message .= "📋 Nomor Tiket: *{$ticket->ticket_number}*\n";
        $message .= "📍 Lokasi: {$ticket->lokasi}\n";
        $message .= "📝 Deskripsi: {$ticket->deskripsi_masalah}\n";
        $message .= "⚡ Prioritas: " . strtoupper($ticket->prioritas) . "\n\n";
        $message .= "Silakan segera ditindaklanjuti.\n";
        $message .= "Terima kasih! 🙏";

        return $this->sendMessage($engineer->no_hp, $message);
    }

    /**
     * Send notification when engineer submits budget request
     */
    public function notifyBudgetRequest($budgetRequest, $engineer, $admins)
    {
        // Create in-app notifications for all admins
        $adminIds = $admins->pluck('id')->toArray();
        $this->notificationService->notifyBudgetRequest($budgetRequest, $adminIds);

        // Send WhatsApp messages
        $message = "*💰 REQUEST BUDGET BARU*\n\n";
        $message .= "Engineer: *{$engineer->name}*\n";
        $message .= "Tiket: {$budgetRequest->troubleTicket->ticket_number}\n";
        $message .= "Nominal: Rp " . number_format($budgetRequest->estimasi_biaya, 0, ',', '.') . "\n";
        $message .= "Keterangan: {$budgetRequest->detil_spesifikasi}\n\n";
        $message .= "Silakan direview dan disetujui.\n";
        $message .= "Terima kasih! 🙏";

        // Send to all admins/managers with delay
        $recipients = [];
        foreach ($admins as $admin) {
            if ($admin->no_hp) {
                $recipients[] = [
                    'phone' => $admin->no_hp,
                    'message' => $message,
                ];
            }
        }

        return $this->sendBulkMessages($recipients);
    }

    /**
     * Send notification when admin transfers budget
     */
    public function notifyBudgetTransfer($transfer, $recipient)
    {
        // Create in-app notification
        $this->notificationService->notifyBudgetTransfer($transfer, $recipient->id);

        // Send WhatsApp message
        $message = "*💸 TRANSFER DANA DITERIMA*\n\n";
        $message .= "Halo *{$recipient->name}*,\n\n";
        $message .= "Anda menerima transfer dana:\n";
        $message .= "💰 Nominal: Rp " . number_format($transfer->jumlah, 0, ',', '.') . "\n";
        $message .= "📝 Keterangan: " . ($transfer->catatan ?? '-') . "\n";
        $message .= "👤 Dari: {$transfer->fromRss->name}\n\n";
        $message .= "Dana sudah masuk ke budget Anda.\n";
        $message .= "Terima kasih! 🙏";

        return $this->sendMessage($recipient->no_hp, $message);
    }
}
