<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class BannerImageDimensions implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    protected int $minWidth;
    protected int $maxWidth;
    protected int $requiredHeight;

    public function __construct(int $minWidth, int $maxWidth, int $requiredHeight)
    {

        $this->minWidth = $minWidth;
        $this->maxWidth = $maxWidth;
        $this->requiredHeight = $requiredHeight;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value->isValid()) {
            $fail('The ' . $attribute . ' is not a valid image file.');
            return;
        }

        try {
            $dimensions = getimagesize($value->getPathname());

            if ($dimensions === false) {
                $fail('The ' . $attribute . ' is not a valid image.');
                return;
            }

            [$width, $height] = $dimensions;

            if ($width < $this->minWidth) {
                $fail('The ' . $attribute . ' width must be at least ' . $this->minWidth . 'px.');
            }

            if ($width > $this->maxWidth) {
                $fail('The ' . $attribute . ' width must not exceed ' . $this->maxWidth . 'px.');
            }

            if ($height !== $this->requiredHeight) {
                $fail('The ' . $attribute . ' height must be exactly ' . $this->requiredHeight . 'px.');
            }
        } catch (\Exception $e) {
            $fail('Failed to validate image dimensions for ' . $attribute . '.');
        }
    }
}
