<?php

namespace App\Exceptions;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

/**
 * Custom Exception untuk menangani error database dengan pesan yang ramah pengguna.
 * 
 * Error asli tetap dicatat ke log untuk keperluan debugging, tapi yang ditampilkan
 * ke user hanyalah pesan singkat dalam Bahasa Indonesia.
 */
class DatabaseException extends \Exception
{
    protected string $sqlState = '';
    protected string $rawMessage = '';

    /**
     * Factory method: buat instance dari QueryException
     */
    public static function fromQueryException(QueryException $e): self
    {
        $sqlState = (string) $e->getCode();
        
        // Mapping SQLSTATE PostgreSQL ke pesan user-friendly
        $message = match ($sqlState) {
            '23505' => 'Data sudah terdaftar di sistem. Periksa kembali NIK, NIK KTP, atau Email Anda.',
            '23503' => 'Referensi data tidak valid. Silakan hubungi Administrator.',
            '23502' => 'Ada field wajib yang belum terisi. Periksa kembali form Anda.',
            '23514' => 'Data yang dimasukkan tidak memenuhi aturan sistem.',
            '22001' => 'Ada data yang terlalu panjang. Periksa kembali isian Anda.',
            '22P02' => 'Format data tidak valid. Periksa kembali tipe isian.',
            default => 'Terjadi kesalahan pada sistem data. Silakan coba lagi atau hubungi Administrator.',
        };

        // Log error asli untuk debugging
        Log::error('[DatabaseException] ' . $e->getMessage(), [
            'sql_state' => $sqlState,
            'sql'       => $e->getSql() ?? null,
        ]);

        $instance = new self($message, 0, $e);
        $instance->sqlState = $sqlState;
        $instance->rawMessage = $e->getMessage();

        return $instance;
    }

    /**
     * Ambil SQLSTATE code
     */
    public function getSqlState(): string
    {
        return $this->sqlState;
    }

    /**
     * Ambil pesan asli (untuk debugging di internal)
     */
    public function getRawMessage(): string
    {
        return $this->rawMessage;
    }
}