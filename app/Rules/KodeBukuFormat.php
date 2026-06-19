<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Tugas 1: Custom Validation Rule untuk format Kode Buku.
 *
 * Format yang valid: BK-[kategori singkat 2-4 huruf besar]-[nomor 3 digit]
 * Contoh: BK-PROG-001, BK-DB-002
 */
class KodeBukuFormat implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !preg_match('/^BK-[A-Z]{2,4}-\d{3}$/', $value)) {
            $fail('Format kode buku harus: BK-XXX-000 (contoh: BK-PROG-001).');
        }
    }
}
