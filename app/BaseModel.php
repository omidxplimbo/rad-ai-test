<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Fanap\Platform\shared\Input;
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
        if (!empty($messages) && !is_array($messages)) {
            $messages = [
                $messages
            ];
        }
        return (object)[
            'hasError' => !empty($messages) ? true : false,
            'message' => !empty($messages) ? $messages : [],
            'aggregations' => !empty($data['aggregations']) ? $data['aggregations'] : 0,
            'count' => !empty($data['count']) ? $data['count'] : 0,
            'result' => (!empty($data['data'])) ? $data['data'] : []
        ];
    }

    public function edit($id)
    {
        try {
            $record = $this->find((int)$id);
            if (!isset($record)) {
                return $this->modelResponse('', true, ' شناسه ' . $id . ' یافت نشد');
            }
            return $this->modelResponse(['data' => [$record]]);
        } catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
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
        $errorMessage = '';
        $errorCode = '';
        $prefix = strtoupper(config('database.connections.oracle.username'));
        $errorMessageHandler = Lang::get('error_handler');
        $errorCodeHandler = Lang::get('error_code');
        $splitFields = explode("\n", $messages);

        if (!isset($splitFields[1]) && isset($splitFields[0])) {
            return (object)[
                'hasError' => true,
                'errorCode' => 0,
                'message' => $splitFields[0],
                'count' => '',
                'result' => []
            ];
        }
        $splitFields[1] = str_replace('"', '', $splitFields[1]);


        preg_match('#ORA\-[0-9]+#', $messages, $code);
        if (!empty($code)) {
            $errorMessage = $errorMessageHandler[array_first($code)];
            if (isset($errorCodeHandler[array_first($code)])) {
                $errorCode = $errorCodeHandler[array_first($code)];
            } else {
                $errorCode = $errorCodeHandler['undefinedCode'];
            }
            preg_match('#' . $prefix . '+\.+([a-zA-Z]+[0-9])+\_#', $splitFields[1], $field);
            if (!empty($field)) {
                $realPrefix = strtoupper(array_first($field));
                preg_match('#' . $realPrefix . '+[a-zA-z]+#', $splitFields[1], $field);
                $field = explode($realPrefix, array_first($field));
                $lastColumn = array_last($field);
                $errorMessage = str_replace('#field', $lastColumn, $errorMessage);

                if (!empty($errorMessageHandler[$lastColumn])) {
                    $errorMessage = str_replace($lastColumn, $errorMessageHandler[$lastColumn], $errorMessage);
                }
            }
        }
        return (object)[
            'hasError' => true,
            'errorCode' => !empty($errorCode) ? $errorCode : $errorCodeHandler['undefinedCode'],
            'message' => !empty($errorMessage) ? $errorMessage : $errorMessageHandler['undefinedError'],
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

    function validationLicense($license)
    {
        $err = "valid";
        if (strlen($license) != 9 || !is_numeric($license)) {
            $err = "reject";
        } else {
            $part1 = substr($license, 0, 2);
            $part2 = substr($license, 2, 2);
            $part3 = substr($license, 4, 3);
            $part4 = substr($license, 7, 2);
            if (strpos($part1, '0') !== false) {
                $err = "reject";
            }
            if (!($part2 >= 01 and $part2 <= 76)) {
                $err = "reject";
            }
            if (strpos($part3, '0') !== false) {
                $err = "reject";
            }
            if (!($part4 >= 10 and $part4 <= 99)) {
                $err = "reject";
            }
        }
        return $err;
    }
}
