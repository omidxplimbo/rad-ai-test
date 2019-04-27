<?php

namespace Cms\Packages\operator_package\src\controllers;

use Cms\Packages\operator_package\OperatorPackage;
use Cms\Packages\operator_package\src\request\OperatorPackageRequest;
use Cms\System\Http\Controllers\CmsController;

class OperatorPackagePackageController extends CmsController
{

    private $_fillable = [
        'name' ,
        'numbers'
    ];

    /**
     *  display operator_packages list.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Get(
     *     path="/operator_packages",
     *     description="نمایش لیست بسته های تخصیص",
     *     produces={"application/json"},
     *     tags={"operator_package"},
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
        $response = OperatorPackage::_()->lists();
        return $this->responseHandler($response);
    }

    /**
     * Save operator_package record.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Post(
     *     path="/operator_packages",
     *     description="ایجاد بسته های تخصیص",
     *     tags={"operator_package"},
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
     *          name="name",
     *          in="formData",
     *          type="string",
     *          description="نام",
     *          default="بسته ۱۰۰۰ تایی",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="numbers",
     *          in="formData",
     *          type="number",
     *          description="تعداد بسته",
     *          default="1000",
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

    public function store(OperatorPackageRequest $request)
    {
        $payload = $request->only($this->_fillable);
        $response = OperatorPackage::_()->insertRow($payload);
        return $this->responseHandler($response);
    }

    /**
     *  Get one row of operator_package.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Get(
     *     path="/operator_packages/{id}",
     *     description="دریافت بسته های تخصیص",
     *     tags={"operator_package"},
     *     produces={"application/json"},
     *     consumes={"application/x-www-form-urlencoded"},
     *     @SWG\Parameter(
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
     *          name="id",
     *          in="path",
     *          type="integer",
     *          required=true,
     *     ),
     *     @SWG\Response(
     *         response=200,
     *         description="successful operation."
     *     ),
     *     @SWG\Response(
     *         response=401,
     *         description="Unauthorized action.",
     *     )
     * )
     */

    public function edit($id)
    {
        $response = OperatorPackage::_()->edit($id);
        return $this->responseHandler($response);
    }

    /**
     * Update operator_package record.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Post(
     *     path="/operator_packages/{id}",
     *     description="بروزرسانی بسته های تخصیص",
     *     tags={"operator_package"},
     *     consumes={"application/x-www-form-urlencoded","multipart/form-data"},
     *     produces={"application/json"},
     *     @SWG\Parameter(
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
     *          name="id",
     *          in="path",
     *          type="integer",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="name",
     *          in="formData",
     *          type="string",
     *          description="نام",
     *          default="بسته ۱۰۰۰ تایی",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="numbers",
     *          in="formData",
     *          type="number",
     *          description="تعداد بسته",
     *          default="1000",
     *          required=true,
     *     ),
     *     @SWG\Response(
     *         response=200,
     *         description="Update record."
     *     ),
     *     @SWG\Response(
     *         response=401,
     *         description="Unauthorized action.",
     *     )
     * )
     */

    public function update(OperatorPackageRequest $request, $id)
    {
        $payload = $request->only($this->_fillable);
        $response = OperatorPackage::_()->updateRow($payload, $id);
        return $this->responseHandler($response);
    }

}
