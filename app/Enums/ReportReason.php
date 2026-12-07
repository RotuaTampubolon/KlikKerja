<?php

namespace App\Enums;

enum ReportReason: string
{
    case Fraud = 'fraud';
    case MoneyRequest = 'money_request';
    case Harassment = 'harassment';
    case FalseData = 'false_data';
    case ChildLabor = 'child_labor';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Fraud => 'Penipuan',
            self::MoneyRequest => 'Permintaan Uang',
            self::Harassment => 'Pelecehan',
            self::FalseData => 'Data Palsu',
            self::ChildLabor => 'Pekerja Anak',
            self::Other => 'Alasan Lainnya',
        };
    }
}
