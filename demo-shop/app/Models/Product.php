<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Модель товара каталога.
 *
 * @property int    $id
 * @property string $name
 * @property string $slug
 * @property string $description
 * @property int    $price  Цена в копейках.
 * @property int    $stock  Остаток на складе.
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
    ];

    /**
     * Определяет привязку типов атрибутов.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }
}
