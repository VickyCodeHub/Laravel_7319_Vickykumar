<?php
namespace App\\Models;
use Illuminate\\Database\\Eloquent\\Model;
class LabProduct extends Model {
    protected $table = 'lab8_products';
    protected $fillable = ['name', 'category', 'price'];
}
