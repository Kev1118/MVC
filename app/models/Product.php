<?php 

/**
 * User class
 */

class Product
{
    use Model;

    protected $table = 'products';
    protected $allowedColumns = [
        'name', 
        'email',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}