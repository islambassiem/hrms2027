<?php

namespace App\Enums;

enum FamilyRelationshipEnum: string
{
    case HUSBAND = 'husband';

    case WIFE = 'wife';

    case SON = 'son';

    case DAUGHER = 'daughter';

    case FATHER = 'father';

    case MOTHER = 'mother';

    public function label(): string
    {
        return match ($this) {
            self::HUSBAND => app()->getLocale() === 'ar' ? 'زوج' : 'Husband',
            self::WIFE => app()->getLocale() === 'ar' ? 'زوجة' : 'Wifr',
            self::SON => app()->getLocale() === 'ar' ? 'ابن' : 'Son',
            self::DAUGHER => app()->getLocale() === 'ar' ? 'ابنه' : 'Daughter',
            self::FATHER => app()->getLocale() === 'ar' ? 'اب' : 'Father',
            self::MOTHER => app()->getLocale() === 'ar' ? 'ام' : 'Mother',
        };
    }
}
