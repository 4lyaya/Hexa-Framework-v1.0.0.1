<?php

namespace Hexa\App\Models;

use Hexa\Core\Model;

class Task extends Model
{
    protected $fillable = ['title', 'status'];
}