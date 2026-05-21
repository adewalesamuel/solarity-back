<?php

namespace App\Solarity;

class EstimateStatus
{
    public const DRAFT = 'draft';
    public const VALIDATED = 'validated';
    public const SENT = 'sent';
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function getEstimateStatusList(): array {
        return [
            self::DRAFT,
            self::VALIDATED,
            self::SENT,
        ];
    }
}
