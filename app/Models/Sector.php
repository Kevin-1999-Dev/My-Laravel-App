<?php

namespace App\Models;

use Database\Factories\SectorFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'code', 'status', 'sort_order'])]
class Sector extends Model
{
    /** @use HasFactory<SectorFactory> */
    use HasFactory;
}
