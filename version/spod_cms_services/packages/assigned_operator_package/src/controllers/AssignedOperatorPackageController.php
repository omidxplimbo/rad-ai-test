<?php

namespace Cms\Packages\assigned_operator_package\src\controllers;

use Cms\Packages\assigned_operator_package\AssignedOperatorPackage;
use Cms\Packages\assigned_operator_package\src\request\AssignedOperatorStatusRequest;
use Cms\Packages\assigned_operator_package\src\request\AssignedOperatorPackageRequest;
use Cms\System\Http\Controllers\CmsController;

class AssignedOperatorPackageController extends CmsController
{

    private $_fillable = [
        'operator_id',
        'package_id'
    ];

    /**
     *  display assigned_operator_packages list.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Get(
     *     path="/assigned_operator_packages",
     *     description="نمایش بسته های تخصیص داده شده به اپراتور",
     *     produces={"application/json"},
     *     tags={"assigned_operator_package"},
     *    @SWG\Parameter(
     *          name="Access-Token",
     *          in="header",
     *          type="string",
     *          required=true,
     *     ),
     *    @SWG\Parameter(
     *          name="Client-Id",
     *          in="header",
     *          type="string",
     *          required=true,
     *     ),
     *     @SWG\Response(
     *         response=200,
     *         description="successful operation."
     *     ),
     *     @SWG\Response(
     *         response=401,
     *         description="unauthorized action.",
     *     )
     * )
     */

    public function lists()
    {
        $response = AssignedOperatorPackage::_()->lists();
        return $this->responseHandler($response);
    }

    /**
     * Save operator_package record.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Post(
     *     path="/assigned_operator_packages",
     *     description="اختصاص بسته به اپراتور",
     *     tags={"assigned_operator_packages"},
     *     consumes={"application/x-www-form-urlencoded","multipart/form-data"},
     *     produces={"application/json"},
     *    @SWG\Parameter(
     *          name="Access-Token",
     *          in="header",
     *          type="string",
     *          required=true,
     *     ),
     *    @SWG\Parameter(
     *          name="Client-Id",
     *          in="header",
     *          type="string",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="operator_id",
     *          in="formData",
     *          type="number",
     *          description="شناسه اپراتور",
     *          default="2191",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="package_id",
     *          in="formData",
     *          type="number",
     *          description="شناسه بسته",
     *          default="1",
     *          required=true,
     *     ),
     *     @SWG\Response(
     *         response=200,
     *         description="save record."
     *     ),
     *     @SWG\Response(
     *         response=401,
     *         description="Unauthorized action.",
     *     )
     * )
     */
    public function store(AssignedOperatorPackageRequest $request)
    {
        $payload = $request->only($this->_fillable);
        $response = AssignedOperatorPackage::_()->generateOperatorPackage($payload);
        return $this->responseHandler($response);
    }


    public function listCheckOperates()
    {
        $response = AssignedOperatorPackage::_()->listCheckOperates();
        return $this->responseHandler($response);
    }

    public function assignOperatorReport()
    {
        $response = AssignedOperatorPackage::_()->assignOperatorReport();
        return $this->responseHandler($response);
    }

    public function status(AssignedOperatorStatusRequest $request)
    {
        $payload = $request->only([
            'license',
            'status',
            'traverse_ocr_id'
        ]);
        $response = AssignedOperatorPackage::_()->statusAssigned($payload);
        return $this->responseHandler($response);
    }

    public function end_of_work()
    {
        $response = AssignedOperatorPackage::_()->operatorEndOfWork();
        return $this->responseHandler($response);
    }
}
