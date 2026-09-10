<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'category_id',
    'name',
    'description',
    'price',
    'enabled',
    'stock',
    'position'
])]
class Product extends Model
{
    use HasFactory;
}