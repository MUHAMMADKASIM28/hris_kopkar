<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

trait HasIndexFilter
{
    /**
     * Apply search ke query (single atau multi kolom + relasi).
     *
     * @param  Builder  $query
     * @param  Request  $request
     * @param  array    $columns    Contoh: ['nama', 'kode', 'karyawan.nama_lengkap']
     * @param  string   $searchKey  Nama parameter search (default: 'q')
     */
    protected function applySearch(Builder $query, Request $request, array $columns = [], string $searchKey = 'q'): Builder
    {
        if (!$request->filled($searchKey) || empty($columns)) {
            return $query;
        }

        $search = $request->get($searchKey);

        $query->where(function (Builder $q) use ($search, $columns) {
            foreach ($columns as $column) {
                if (str_contains($column, '.')) {
                    // Kolom relasi: 'karyawan.nama_lengkap'
                    [$relation, $field] = explode('.', $column, 2);
                    $q->orWhereHas($relation, function (Builder $sub) use ($field, $search) {
                        $sub->where($field, 'ilike', "%{$search}%");
                    });
                } else {
                    // Kolom biasa
                    $q->orWhere($column, 'ilike', "%{$search}%");
                }
            }
        });

        return $query;
    }

    /**
     * Apply filter by kolom dengan operator '='.
     *
     * @param  Builder  $query
     * @param  Request  $request
     * @param  array    $filters  Format: ['kolom' => 'param_request']
     *                            Contoh: ['status_karyawan' => 'status', 'unit_kerja_id' => 'unit_kerja_id']
     */
    protected function applyFilters(Builder $query, Request $request, array $filters = []): Builder
    {
        foreach ($filters as $column => $param) {
            if ($request->filled($param)) {
                $query->where($column, $request->get($param));
            }
        }

        return $query;
    }

    /**
     * Apply sort dengan whitelist.
     */
    protected function applySort(Builder $query, Request $request, string $default = 'created_at', string $dir = 'desc'): Builder
    {
        $sortColumn = $request->get('sort', $default);
        $sortDir    = $request->get('dir', $dir);

        if (!in_array($sortDir, ['asc', 'desc'])) {
            $sortDir = $dir;
        }

        return $query->orderBy($sortColumn, $sortDir);
    }

    /**
     * Paginate standar dengan preserve query string.
     */
    protected function paginateQuery(Builder $query, int $perPage = 20)
    {
        return $query->paginate($perPage)->withQueryString();
    }
}