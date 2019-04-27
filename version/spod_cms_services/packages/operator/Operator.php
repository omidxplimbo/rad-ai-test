<?php

namespace Cms\Packages\operator;

use App\BaseModel;
use Fanap\Platform\Fanapium;
use Cms\Packages\pod_business\PodBusiness;
use Illuminate\Support\Facades\Input;

class Operator extends BaseModel
{
    private static $_instance = null;
    public $timestamps = true;

    protected $casts = [
        'user_id' => 'int',
        'sso_id' => 'int',
        'tsp_serial' => 'int',
    ];

    protected $fillable = [
        'user_id',
        'sso_id',
        'type',
        'tsp_serial',
        'first_name',
        'last_name'
    ];
    
    public static function _()
    {
        if (self::$_instance == null) {
            self::$_instance = new Operator;
        }
        return self::$_instance;
    }

    public function listOperator()
    {
        $getSsoId=Fanapium::_()->getUserProfile();
        if ($getSsoId->hasError == true) {
            return $getSsoId;
        }
        $adminResult = Operator::where(['sso_id'=>$getSsoId->result->ssoId,'type'=>'tsp_admin'])->get()->toArray();

        if (count($adminResult)) {
            $operatorResult=Operator::where(['tsp_serial'=>$adminResult[0]['tsp_serial'],'type'=>'tsp_operator'])->get()->toArray();
            return $this->modelResponse(['data' => $operatorResult, 'count' => count($operatorResult)]);
        }
        return $this->modelResponse(['data' => $adminResult, 'count' => count($adminResult)]);
    }

}
