<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Lang;

class BaseModel extends Model
{
    public $_pagination = 999;

    public static function createSmsMessageQueues($data)
    {
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        return DB::table('sms_message_queues')->insert($data);
    }

    public function lists($with = [])
    {
        $attributes['offset'] = !empty(Input::get('offset')) ? (int)Input::get('offset') : 0;
        $attributes['size'] = !empty(Input::get('size')) ? (int)Input::get('size') : $this->_pagination;
        if (!empty($with)) {
            $result = $this->with($with)->limit($attributes['size'])->offset($attributes['offset'])->get();
        } else {
            $result = $this->limit($attributes['size'])->offset($attributes['offset'])->get();
        }
        return $this->modelResponse(['data' => $result->toArray(), 'count' => $this->count()]);
    }

    public function modelResponse($data, $error = false, $message = '')
    {
        if (!empty($error) && $error == true) {
            $messages = $message;
        }
        $count = 0;
        if (!empty($data['data'])) {
            $count = !empty($data['count']) ? $data['count'] : count($data);
        }
        if (!empty($messages) && !is_array($messages)) {
            $messages = [
                $messages
            ];
        }
        return (object)[
            'hasError' => !empty($messages) ? true : false,
            'message' => !empty($messages) ? $messages : [],
            'count' => $count,
            'result' => !empty($data['data']) ? $data['data'] : []
        ];
    }

    public function edit($id)
    {
        $record = $this->find((int)$id);
        if (!isset($record)) {
            return $this->modelResponse('', true, ' شناسه ' . $id . ' یافت نشد');
        }
        return $this->modelResponse(['data' => [$record]]);
    }

    public function insertRow($payload)
    {
        try {
            $response = $this->create($payload);
            return $this->modelResponse(['data' => $response]);
        } catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
    }

    public function errorHandler($messages)
    {
        $errorMessage = '' ;
        $prefix =  strtoupper(config('database.connections.oracle.username'));
        $errorHandler = Lang::get('error_handler');
        $splitFields = explode("\n",$messages);
        $splitFields[1] = str_replace('"','',$splitFields[1]);
        preg_match('#ORA\-[0-9]+#',$messages,$code);
        if(!empty($code)){
            $errorMessage = $errorHandler[array_first($code)];
            preg_match('#'.$prefix.'+\.+([a-zA-Z]+)\_#',$splitFields[1],$field);
            if(!empty($field)){
                $realPrefix = strtoupper(array_first($field));
                preg_match('#'.$realPrefix.'+[a-zA-z]+#',$splitFields[1],$field);
                $field = explode($realPrefix,array_first($field));
                $lastColumn = array_last($field) ;
                $errorMessage = str_replace('#field',$lastColumn,$errorMessage);
                if(!empty($errorHandler[$lastColumn])){
                    $errorMessage = str_replace($lastColumn,$errorHandler[$lastColumn],$errorMessage);
                }
            }
        }
        return (object)[
            'hasError' => true,
            'message' => !empty($errorMessage) ? $errorMessage : $errorHandler['undefinedError'] ,
            'count' => '',
            'result' => []
        ];
    }
    

    public function updateRow($payload, $id)
    {
        $record = $this->find((int)$id);
        if (!isset($record)) {
            return $this->modelResponse('', true, ' شناسه ' . $id . ' یافت نشد');
        }
        if (!empty($record->version)) {
            $payload['version'] = $record->version + 1;
        }
        try {
            $record->update($payload);
            return $this->modelResponse(['data' => $record]);
        } catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
    }

}
