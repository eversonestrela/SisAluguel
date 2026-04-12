<?php

namespace Services;

use Repositories\MessageRepository;
use Core\Logger;

class MessageService
{
    private MessageRepository $messages;

    public function __construct()
    {
        $this->messages = new MessageRepository();
    }

    public function send(int $senderId, int $receiverId, string $subject, string $body): int
    {
        $id = $this->messages->insert([
            'sender_id'   => $senderId,
            'receiver_id' => $receiverId,
            'subject'     => $subject,
            'body'        => $body,
        ]);

        Logger::log('message_sent', "Mensagem #{$id} enviada para usuário #{$receiverId}.", $senderId);
        return $id;
    }

    public function markRead(int $messageId, int $userId): void
    {
        $msg = $this->messages->findById($messageId);
        if ($msg && (int)$msg['receiver_id'] === $userId) {
            $this->messages->markRead($messageId);
        }
    }
}
