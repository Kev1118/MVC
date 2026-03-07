<?php 

/**
 * User class
 */

class User
{
    use Model;

    protected $table = 'users';
    protected $allowedColumns = [
        'name', 
        'email',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}