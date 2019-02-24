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
        $finalMessage = [];
        $errors = explode("\n", $messages);
        if (!empty($errors) && is_array($errors)) {
            foreach ($errors as $e => $error) {
                if (strpos($error, 'Error') !== false) {
                    array_push($finalMessage, $error);
                }
            }
        }
        return (object)[
            'hasError' => true,
            'message' => $finalMessage,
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
