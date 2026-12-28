<?php

namespace App\Concerns;

trait GeneratesSingleWord
{
    protected array $words = [
        'كتاب', 'قلم', 'مدرسة', 'جامعة', 'سيارة', 'طائرة', 'مدينة', 'قرية',
        'شمس', 'قمر', 'بحر', 'نهر', 'جبل', 'صحراء', 'شجرة', 'زهرة',
        'مشروع', 'نظام', 'برنامج', 'تطبيق', 'موقع', 'بيانات', 'ملف', 'تقرير',
        'سريع', 'جميل', 'كبير', 'صغير', 'جديد', 'قديم', 'مهم', 'مفيد',
    ];

    public function arabicWord(): string
    {
        return $this->words[fake()->numberBetween(0, \count($this->words) - 1)];
    }

    public function englishWord(): string
    {
        return preg_replace('/[^a-zA-Z\s]/', '', fake()->words(2, true));
    }
}
