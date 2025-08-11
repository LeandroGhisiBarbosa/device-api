<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Device
{
    protected $table = 'devices';
    
    protected $fillable = [
        'name',
        'location', 
        'purchase_date',
        'in_use',
        'user_id'
    ];

    /**
     * Create a new device
     */
    public static function create(array $data): array
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        
        $id = DB::table('devices')->insertGetId($data);
        
        return self::findById($id);
    }

    /**
     * Find device by ID
     */
    public static function findById(int $id): ?array
    {
        $result = DB::table('devices')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();
            
        return $result ? (array) $result : null;
    }

    /**
     * Update device
     */
    public static function updateDevice(int $id, array $data): bool
    {
        $data['updated_at'] = now();
        
        return DB::table('devices')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->update($data) > 0;
    }

    /**
     * Soft delete device
     */
    public static function softDelete(int $id): bool
    {
        return DB::table('devices')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->update([
                'deleted_at' => now(),
                'updated_at' => now()
            ]) > 0;
    }

    /**
     * Toggle device usage status
     */
    public static function toggleUse(int $id): bool
    {
        $device = self::findById($id);
        if (!$device) {
            return false;
        }

        return self::updateDevice($id, [
            'in_use' => !$device['in_use']
        ]);
    }

    /**
     * Get devices with pagination and filters
     */
    public static function getDevices(int $userId, array $filters = [], int $perPage = 15, int $page = 1): array
    {
        $query = DB::table('devices')
            ->where('user_id', $userId)
            ->whereNull('deleted_at');

        // Apply filters
        if (isset($filters['in_use']) && $filters['in_use'] !== '') {
            $query->where('in_use', (bool) $filters['in_use']);
        }

        if (isset($filters['location']) && !empty($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        if (isset($filters['date_from']) && !empty($filters['date_from'])) {
            $query->where('purchase_date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && !empty($filters['date_to'])) {
            $query->where('purchase_date', '<=', $filters['date_to']);
        }

        // Apply ordering
        $orderBy = $filters['order_by'] ?? 'created_at';
        $orderDirection = $filters['order_direction'] ?? 'desc';
        
        $validOrderColumns = ['name', 'location', 'purchase_date', 'in_use', 'created_at'];
        if (in_array($orderBy, $validOrderColumns)) {
            $query->orderBy($orderBy, $orderDirection);
        }

        // Get total count
        $total = $query->count();

        // Apply pagination
        $offset = ($page - 1) * $perPage;
        $devices = $query->offset($offset)->limit($perPage)->get();

        return [
            'data' => $devices->toArray(),
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total)
        ];
    }

    /**
     * Check if device belongs to user
     */
    public static function belongsToUser(int $deviceId, int $userId): bool
    {
        return DB::table('devices')
            ->where('id', $deviceId)
            ->where('user_id', $userId)
            ->whereNull('deleted_at')
            ->exists();
    }
}
