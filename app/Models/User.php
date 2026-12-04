<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'phone_number',
        'password',
        'role',
        'status',
        'employed_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'status' => 'integer', // Memastikan status dibaca sebagai angka 0 atau 1
            'employed_at' => 'date', // Otomatis mengubah string database menjadi objek Carbon/Date di PHP
        ];
    }

    /**
     * Get the human-readable label for the user's role.
     */
    public function getRoleLabelAttribute()
    {
        return [
            'bagian_gudang' => 'Bagian Gudang',
            'kepala_bagian_gudang' => 'Kepala Bagian Gudang',
            'bagian_produksi' => 'Bagian Produksi',
            'manajer_produksi' => 'Manajer Produksi',
            'direktur_utama' => 'Direktur Utama',
        ][$this->role] ?? ucfirst($this->role);
    }
}