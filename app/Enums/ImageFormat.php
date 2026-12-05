<?php

namespace App\Enums;

use Imagick;

// Formatos de imagen que puede procesar Media Library para generar miniaturas.
enum ImageFormat: string
{
    case Jpeg = 'jpeg';
    case Png = 'png';
    case Webp = 'webp';
    case Gif = 'gif';

    /**
     * Extensiones aceptadas para la regla mimes.
     *
     * @return list<string>
     */
    public function extensions(): array
    {
        return match ($this) {
            self::Jpeg => ['jpg', 'jpeg'],
            default => [$this->value],
        };
    }

    public function mimeType(): string
    {
        return 'image/'.$this->value;
    }

    /**
     * El driver configurado (GD o Imagick) puede leer y escribir el formato.
     */
    public function isSupported(): bool
    {
        if (config('media-library.image_driver') === 'imagick') {
            return extension_loaded('imagick') && Imagick::queryFormats(strtoupper($this->value)) !== [];
        }

        if (! function_exists('gd_info')) {
            return false;
        }

        $gd = gd_info();

        return match ($this) {
            self::Jpeg => (bool) ($gd['JPEG Support'] ?? false),
            self::Png => (bool) ($gd['PNG Support'] ?? false),
            self::Webp => (bool) ($gd['WebP Support'] ?? false),
            self::Gif => ($gd['GIF Read Support'] ?? false) && ($gd['GIF Create Support'] ?? false),
        };
    }

    /**
     * @return list<self>
     */
    public static function supported(): array
    {
        return array_values(array_filter(self::cases(), fn (self $format): bool => $format->isSupported()));
    }

    /**
     * @return list<string>
     */
    public static function supportedExtensions(): array
    {
        return array_merge(...array_map(fn (self $format): array => $format->extensions(), self::supported()) ?: [[]]);
    }

    /**
     * Valor para el atributo accept del input de archivo.
     */
    public static function acceptAttribute(): string
    {
        return implode(',', array_map(fn (self $format): string => $format->mimeType(), self::supported()));
    }
}
