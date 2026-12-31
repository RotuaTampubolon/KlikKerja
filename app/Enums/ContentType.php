<?php

namespace App\Enums;

enum ContentType: string
{
    case Banner = 'banner';
    case Faq = 'faq';
    case HelpPage = 'help_page';

    public function label(): string
    {
        return match ($this) {
            self::Banner => 'Banner',
            self::Faq => 'FAQ',
            self::HelpPage => 'Halaman bantuan',
        };
    }
}