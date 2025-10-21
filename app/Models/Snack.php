<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Snack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'photo',
        'stock',
        'sold_today',
        'last_restock_date',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'last_restock_date' => 'date'
    ];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // Check if snack is in stock
    public function inStock()
    {
        return $this->stock > 0;
    }

    // Reduce stock when purchased
    public function reduceStock($quantity)
    {
        $this->stock -= $quantity;
        $this->sold_today += $quantity;
        $this->save();
    }

    // Update stock (for admin)
    public function updateStock($newStock)
    {
        $this->stock = $newStock;
        $this->last_restock_date = now();
        $this->save();
    }

    // Get photo URL - handles both local and online images
    public function getPhotoUrl()
    {
        if (!$this->photo) {
            return asset('images/default-snack.jpg');
        }

        // Check if it's a URL (starts with http)
        if (str_starts_with($this->photo, 'http')) {
            return $this->photo;
        }

        // Check if local file exists
        if (file_exists(public_path('images/snacks/' . $this->photo))) {
            return asset('images/snacks/' . $this->photo);
        }

        // Return default if no image found
        return asset('images/default-snack.jpg');
    }

    // Reset daily sales (can be called via scheduler)
    public static function resetDailySales()
    {
        self::query()->update(['sold_today' => 0]);
    }
}
