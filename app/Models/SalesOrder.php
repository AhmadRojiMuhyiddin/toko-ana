<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $guarded = [];

    public static function generateNomorSalesOrder(): string
    {
        $last = self::where('no_so', 'LIKE', 'SO-%')
            ->orderByDesc('no_so')
            ->first();

        $lastNumber = 0;

        if ($last && preg_match('/SO-(\d+)/', $last->no_so, $matches)) {
            $lastNumber = (int) $matches[1];
        }

        $nextNumber = $lastNumber + 1;

        return 'SO-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function details()
    {
        return $this->hasMany(SalesOrderDetails::class);
    }
}
