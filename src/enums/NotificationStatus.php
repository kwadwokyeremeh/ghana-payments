<?php

namespace SerenityTechnologies\GhanaPayments\enums;

enum NotificationStatus: string
{
    case COMPLETED = 'COMPLETED';
    case PENDING = 'PENDING';
    case FAILED = 'FAILED';
    case EXPIRED = 'EXPIRED';

    /**
     * @throws \Exception
     */
    public static function fromTransactionStatus(TransactionStatus $transactionStatus): self
    {
        return match ($transactionStatus) {
            TransactionStatus::COMPLETED => self::COMPLETED,
            TransactionStatus::PENDING => self::PENDING,
            TransactionStatus::FAILED => self::FAILED,
            TransactionStatus::EXPIRED => self::EXPIRED,
            TransactionStatus::CREATED => throw new \Exception('To be implemented'),
            TransactionStatus::TRANSACTION_EXISTS => throw new \Exception('To be implemented'),
            TransactionStatus::SUCCESS => throw new \Exception('To be implemented'),
        };
    }
    public static function fromMyGHPayStatus(string $myGHPayStatus): self
    {
        return match ($myGHPayStatus) {
            'COMPLETED' => self::COMPLETED,
            'PENDING' => self::PENDING,
            'FAILED' => self::FAILED,
            'EXPIRED' => self::EXPIRED,
        };
    }
}
