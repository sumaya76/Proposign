<?php

namespace App\Enums;

class EmailType
{
    const ADD_WITNESS = 'add_witness';
    const WITNESS_SIGNATURE = 'witness_signature';
    const CLIENT_SIGNATURE = 'client_signature';
    const ADD_REVIEWER = 'add_reviewer';
    const REVIEW = 'review';
    const RESPONSE_REVIEW = 'response_review';

    public static function values(): array
    {
        return [
            self::ADD_WITNESS,
            self::WITNESS_SIGNATURE,
            self::CLIENT_SIGNATURE,
            self::ADD_REVIEWER,
            self::REVIEW,
            self::RESPONSE_REVIEW,
        ];
    }
}
