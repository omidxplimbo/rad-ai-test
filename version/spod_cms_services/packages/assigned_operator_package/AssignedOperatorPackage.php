<?php

namespace Cms\Packages\assigned_operator_package;

use App\BaseModel;
use Carbon\Carbon;
use Cms\Packages\operator\Operator;
use Cms\Packages\operator_package\OperatorPackage;
use Cms\Packages\traverse_ocr\TraverseOcr;
use Fanap\Platform\Fanapium;
use Illuminate\Support\Facades\DB;


class AssignedOperatorPackage extends BaseModel
{
    private static $_instance = null;
    public $timestamps = true;
    protected $casts = [
        'operator_id',
        'operator_package_id',
        'traverse_ocr_id',
        'author_id',
        'date',
        'license'
    ];
    protected $fillable = [
        'operator_id',
        'operator_package_id',
        'traverse_ocr_id',
        'author_id',
        'date',
        'status',
        'license'
    ];


    public static function _()
    {
        if (self::$_instance == null) {
            self::$_instance = new AssignedOperatorPackage;
        }
        return self::$_instance;
    }

//    public function assigned_ocr()
//    {
//        return $this->belongsTo(TraverseOcr::class,'traverse_ocr_id','id');
//    }

    public function generateOperatorPackage($data)
    {
        $package = OperatorPackage::find($data['package_id']);
        if (!isset($package->id)) {
            return $this->modelResponse('', true, 'پکیج مورد نظر یافت نشد');
        }
        $operator = Operator::where('sso_id', $data['operator_id'])->exists();
        if (!$operator) {
            return $this->modelResponse('', true, 'اپراتور مورد نظر یافت نشد');
        }

        $alreadyAssigned = AssignedOperatorPackage::where(['operator_id' => $data['operator_id'], 'status' => 'unknown', 'end_of_work' => 0])->exists();
        if($alreadyAssigned){
            return $this->modelResponse('', true, 'اپراتور هنوز بسته ی اختصاص داده شده باز دارد');
        }
        $traverseOcrs = DB::table('traverse_ocrs')
            ->select([
                'traverse_ocrs.id',
                'traverse_ocrs.license'
            ])
            ->leftJoin('assigned_operator_packages', 'assigned_operator_packages.traverse_ocr_id', 'traverse_ocrs.id')
            ->where('traverse_ocrs.state', 'check_operate')
            ->whereNull('assigned_operator_packages.traverse_ocr_id')
            ->limit($package->numbers)
            ->get();
        if ($traverseOcrs->isEmpty()) {
            return $this->modelResponse('', true, 'ترددی برای اختصاص دادن یافت نشد');
        }
        $bulkAssigned = [];
        foreach ($traverseOcrs as $traverseOcr) {
            array_push($bulkAssigned, [
                'operator_id' => (int)$data['operator_id'],
                'operator_package_id' => $package->id,
                'traverse_ocr_id' => (int)$traverseOcr->id,
                'status' => 'unknown',
                'license' => $traverseOcr->license
            ]);
        }
        try {
            AssignedOperatorPackage::insert($bulkAssigned);
            return $this->modelResponse(['data' => true]);
        } catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
    }

    public function listCheckOperates()
    {

        $getSsoId = Fanapium::_()->getUserProfile();
        if ($getSsoId->hasError == true) {
            return $getSsoId;
        }
        try {
            $select = [
                'assigned_operator_packages.traverse_ocr_id as ocr_id',
                'assigned_operator_packages.license',
                'call_check_operates.accuracy_front_license',
                'call_check_operates.accuracy_back_license',
                'call_check_operates.accuracy_vehicle_class',
                'call_check_operates.traverse_time',
                'call_check_operates.avg_accuracy_license_back_front',
                'call_check_operates.license_text_image'
            ];
            $queryResult = DB::table('assigned_operator_packages')->select($select)
                ->where('assigned_operator_packages.status', 'unknown')
                ->where('assigned_operator_packages.operator_id',  $getSsoId->result->ssoId)
                ->leftJoin('call_check_operates', 'assigned_operator_packages.traverse_ocr_id', 'call_check_operates.traverse_ocr_id')
                ->get();
            $result = [];
            foreach ($queryResult as $row) {
                $images = DB::select("
					SELECT oretcs2_photoblobmsgs.idonphototext as imageId FROM tbl_traverse_photo 
					LEFT JOIN oretcs2_photoblobmsgs ON tbl_traverse_photo.idonphototext = oretcs2_photoblobmsgs.idonphototext
					where tbl_traverse_photo.traverseid = {$row->ocr_id}
				");
                $row->images = $images;
                $result[] = $row;
            }
        } catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
        return $this->modelResponse(['data' => $result, 'count' => count($result)]);

    }

    public function assignOperatorReport()
    {
        $getSsoId = Fanapium::_()->getUserProfile();
        if ($getSsoId->hasError == true) {
            return $getSsoId;
        }
        $operator = Operator::where('sso_id', $getSsoId->result->ssoId)->exists();
        if (!$operator) {
            return $this->modelResponse('', true, 'اپراتور مورد نظر یافت نشد');
        }
        try {

            $select = [
                DB::raw("status,COUNT(status) as total")
            ];
            $totalResult = AssignedOperatorPackage::select($select)
                ->where(['operator_id'=> $getSsoId->result->ssoId])
                ->groupBy('status')
                ->get()
                ->toArray();
            $accept = 0;
            $reject = 0;
            $remaining = 0;
            foreach ($totalResult as $row) {
                if ($row['status'] == 'accept') {
                    $accept = $row['total'];
                }
                if ($row['status'] == 'reject') {
                    $reject = $row['total'];
                }
                if ($row['status'] == 'unknown') {
                    $remaining = $row['total'];
                }
            }
        } catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
        return $this->modelResponse(['data'=>[
            'total'=>$accept+$reject+$remaining,
            'accept'=>(int)$accept,
            'reject'=>(int)$reject,
            'remaining'=>(int)$remaining
        ]]);
    }



    public function statusAssigned($payload){
        $validationLicense = $this->validationLicense($payload['license']);
        if( $validationLicense == 'reject'){
            return $this->modelResponse('', true, 'پلاک ارسال شده نامعتبر می باشد');
        }
        $user = Fanapium::_()->getUserProfile();
        if ($user == null || $user->hasError == true) {
            return $user;
        }
        $assigned = AssignedOperatorPackage::where('traverse_ocr_id',$payload['traverse_ocr_id'])->first();
        if(!isset($assigned->id)){
            return $this->modelResponse('', true, 'تردد ارسال شده یافت می باشد');
        }
        if( $assigned->status != 'unknown' ){
            return $this->modelResponse('', true, 'تردد ارسال شده قبلا تعیین وضعیت شده است');
        }
        $assigned->license = $payload['license'];
        $assigned->status = $payload['status'];
        $assigned->author_id = $user->result->ssoId;
        $assigned->date = Carbon::now();
        try{
            $assigned->update();
            return $this->modelResponse(['data' => true]);
        }catch (\Exception $e) {
            return $this->errorHandler($e->getMessage());
        }
    }


    public function operatorEndOfWork(){
        $user = Fanapium::_()->getUserProfile();
        if ($user == null || $user->hasError == true) {
            return $user;
        }
        try{
            $response = AssignedOperatorPackage::where(['operator_id' => $user->result->ssoId , 'end_of_work' => 0])->update(['end_of_work' => 1]);
            if( $response == 0 ){
                return $this->modelResponse('', true, 'ترددی برای پایان کار یافت نشد');
            }
            return $this->modelResponse(['data' => true]);
        }catch (\Exception $e) {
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
        return $err ;
    }


}
