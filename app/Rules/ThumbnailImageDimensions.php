<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ThumbnailImageDimensions implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */

    protected int $width;
    protected int $height;

    public function __construct(int $width, int $height)
    {
        $this->width = $width;
        $this->height = $height;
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

            if ($width !== $this->width || $height !== $this->height) {
                $fail('The ' . $attribute . ' must be exactly ' . $this->width . 'x' . $this->height . ' pixels.');
            }
        } catch (\Exception $e) {
            $fail('Failed to validate image dimensions for ' . $attribute . '.');
        }
    }
}
