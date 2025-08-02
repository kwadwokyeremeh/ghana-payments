<?php

namespace SerenityTechnologies\GhanaPayments\enums;

use Exception;

enum TransactionStatus: string
{
    case CREATED = 'CREATED';
    case PENDING = 'PENDING';
    case COMPLETED = 'COMPLETED';
    case EXPIRED = 'EXPIRED';
    case FAILED = 'FAILED';
    case TRANSACTION_EXISTS = 'TRANSACTION EXISTS';
    case SUCCESS = 'SUCCESS';


    /**
     * @throws Exception
     */
    public static function get(TransactionStatus|string $transactionStatus): string
    {
        if($transactionStatus instanceof TransactionStatus){
            return mb_strtoupper($transactionStatus->name);
        }
        else{
            return match ($transactionStatus){
                self::CREATED->name => self::CREATED->value,
                self::PENDING->name => self::PENDING->value,
                self::COMPLETED->name => self::COMPLETED->value,
                self::EXPIRED->name => self::EXPIRED->value,
                self::FAILED->name => self::FAILED->value,
                self::TRANSACTION_EXISTS->name => self::TRANSACTION_EXISTS->value,
                self::SUCCESS->name => self::SUCCESS->value,
                default => throw new Exception('TransactionStatus | Unexpected match value '.$transactionStatus),
            };
        }
    }


    /**
     * @throws Exception
     */
    public static function set(TransactionStatus|string $transactionStatus): ?TransactionStatus
    {
        if($transactionStatus instanceof TransactionStatus){
            return $transactionStatus;
        }
        else{
            return match ($transactionStatus){
                self::CREATED->name => self::CREATED,
                self::PENDING->name => self::PENDING,
                self::COMPLETED->name => self::COMPLETED,
                self::EXPIRED->name => self::EXPIRED,
                self::FAILED->name => self::FAILED,
                self::TRANSACTION_EXISTS->name => self::TRANSACTION_EXISTS,
                self::SUCCESS->name => self::SUCCESS,
                default => throw new Exception('TransactionStatus | Unexpected match value '.$transactionStatus),
            };
        }
    }
}
