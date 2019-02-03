<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{

    public $_pagination = 50 ;

    public function modelResponse($data,$error=false,$message=''){
        if( !empty($error) && $error == true ){
            $messages = $message ;
        }
        $count = 0 ;
        if(!empty($data['count'])){
            $count = !empty($data['count']) ? $data['count'] : count($data) ;
        }
        if(  !empty($messages) && !is_array($messages) ){
            $messages = [
                $messages
            ];
        }
        return (object) [
            'hasError' => !empty($messages) ? true : false ,
            'message' => !empty($messages) ? $messages : [] ,
            'count' => $count ,
            'result' => !empty($data['data']) ? $data['data'] : []
        ];
    }
}
