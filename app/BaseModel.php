<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;

class BaseModel extends Model
{
    public $_pagination = 999;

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
        $record = $this->find($id);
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
            if (strpos($e->getMessage(), 'unique constraint')) {
                return $this->chkDuplicate($e->getMessage());
            } else {
                return $this->errorHandler($e->getMessage());
            }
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

    private function chkDuplicate($message)
    {
        $foreign_Key = [
            //list foreign Keys sepandar project
            //gateway table
            'GATEWAYS_NAME_UK' => 'نام دروازه',
            'GATEWAYS_SERIAL_UK' => 'سریال دروازه',
            //tsps table
            'TSPS_NAME_UK' => 'نام tsp',
            'TSPS_SERIAL_UK' => 'سریال tsp',
            'SSO_ID_UK' => 'sso_id',
            //vehicle table
            'VEHICLE_VEHICL_CLAS_UK' => 'نوع خودرو',//؟؟
            '-----' => 'کد خودرو',//؟؟؟
            //call_check_operates table
            'CA_CH_OPERA_TRAVE_OC_ID_UK' => 'شناسه ocr',
            //gateway_vehicles table
            'GATEW_VEHICL_GATEW_SERI_UK' => 'سریال در وازه یا کلاس خودرو',//compand 2 column
            //issuers table
            'ISSUERS_SSO_ID_UK' => 'sso_id',
            //providers table
            'PROVIDERS_NAME_UK' => 'نام',
            'PROVIDERS_SSO_ID_UK' => 'sso_id',
            //self_declarations table
            'SEL_DECLARATION_OC_ID_UK' => 'شناسه ocr',
            //toll_prices table
            'TO_PRI_GATE_SER_VEHI_CL_UK' => 'سریال در وازه یا کلاس خودرو',//compand 2 column
            //traverser_issuers table
            'TRAVERSE_ISSUER_SS_ID_UK' => 'sso_id',
            //traverser_ocrs table
            'TRAVER_LICEN_SS_ID_LICE_UK' => 'sso_id یا پلاک',//compand 2 column
            //tsp_configs table
            'TS_CO_CA_SE_TS_SE_GA_SE_UK' => 'sso_id یا پلاک',//compand 3 column
            //unassigned_tags table
            'UNASSIGNE_TAG_LICENS_UK' => 'پلاک',
            'UNASSIGNE_TAG_TA_SERIA_UK' => 'سریال تگ'
        ];
        foreach ($foreign_Key as $index => $value) {
            if (strpos($message, $index)) {
                return $this->modelResponse('', true, $value . " تکراری می باشد!");
            }
        }
    }

    public function updateRow($payload, $id)
    {
        $record = $this->find($id);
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


    public static function createSmsMessageQueues($data)
    {
        $data['created_at'] = Carbon::now();
        $data['updated_at'] = Carbon::now();
        return DB::table('sms_message_queues')->insert($data);
    }

}
