<?php

namespace Cms\Packages\operator_package;

use App\BaseModel;
use Fanap\Platform\Fanapium;

class OperatorPackage extends BaseModel
{
    private static $_instance = null;
    public $timestamps = true;
    protected $casts = [
        'numbers' => 'int'
    ];
    protected $fillable = [
        'name' ,
        'numbers'
    ];

    public static function _()
    {
        if (self::$_instance == null) {
            self::$_instance = new OperatorPackage;
        }
        return self::$_instance;
    }


}