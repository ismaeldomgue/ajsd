<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;

class DimancheSeance implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $date_seance = Carbon::parse($value);
        $firstSunday = $date_seance->copy()->startOfMonth()->next('Sunday');
        $thirdSunday = $firstSunday->copy()->addWeeks(2);

        if (!$date_seance->isSameDay($firstSunday) && !$date_seance->isSameDay($thirdSunday)) {
            $fail('Les seanes sont autorisées uniquement les 1er et 3e dimanche du mois.');
        }
    }
}
