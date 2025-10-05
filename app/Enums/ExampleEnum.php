<?php

namespace App\Enums;

enum ExampleEnum: string
{
    case One = 'One';
    case Two = 'Two';
    case Three = 'Three';

    /**
     * @return array<string, string>
     */
    public static function dropdown(): array
    {
        return [
            self::One->value   => 'Option 1',
            self::Two->value   => 'Option 2',
            self::Three->value => 'Option 3',
        ];
    }

    /**
     * @return string
     */
    public function toSentence()
    {
        return self::dropdown()[$this->value];
    }

    /**
     * @return array<string, string>
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * @return array<string, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<string, string>
     */
    public static function toArray(): array
    {
        return array_combine(self::values(), self::names());
    }
}
