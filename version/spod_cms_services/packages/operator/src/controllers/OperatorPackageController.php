<?php

namespace Cms\Packages\operator\src\controllers;

use Cms\Packages\operator\Operator;
use Cms\Packages\operator\src\request\OperatorRequest;
use Cms\System\Http\Controllers\CmsController;
use Fanap\Platform\Fanapium;

class OperatorPackageController extends CmsController
{

    private $_fillable = [
        'user_id',
        'sso_id',
        'type',
        'tsp_serial',
        'first_name',
        'last_name'
        ];

    /**
     *  display operators list.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Get(
     *     path="/operators",
     *     description="نمایش لیست اپراتورها",
     *     produces={"application/json"},
     *     tags={"operator"},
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
        $response = Operator::_()->listOperator();
        return $this->responseHandler($response);
    }

    /**
     * Save operator record.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Post(
     *     path="/operators",
     *     description="ایجاد اپراتور",
     *     tags={"operator"},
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
     *          name="user_id",
     *          in="formData",
     *          type="number",
     *          description="شناسه کاربر",
     *          default="26026",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="sso_id",
     *          in="formData",
     *          type="number",
     *          description="شناسه  sso",
     *          default="10002",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="type",
     *          in="formData",
     *          type="string",
     *          description="نوع",
     *          default="401200",
     *          required=true,
     *          enum={"tsp_operator", "tsp_admin"}
     *     ),
     *     @SWG\Parameter(
     *          name="tsp_serial",
     *          in="formData",
     *          type="integer",
     *          description="شناسه tsp",
     *          default="126",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="first_name",
     *          in="formData",
     *          type="string",
     *          description="نام",
     *          default="کاووس",
     *          required=true,
     *     ),
     *
     *     @SWG\Parameter(
     *          name="last_name",
     *          in="formData",
     *          type="string",
     *          description="نام خانوادگی",
     *          default="قبادیان",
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

    public function store(OperatorRequest $request)
    {
        $payload = $request->only($this->_fillable);
        $response = Operator::_()->insertRow($payload);
        return $this->responseHandler($response);
    }

    /**
     *  Get one row of operator.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Get(
     *     path="/operators/{id}",
     *     description="دریافت اپراتور",
     *     tags={"operator"},
     *     produces={"application/json"},
     *     consumes={"application/x-www-form-urlencoded"},
     *     ),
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
        $response = Operator::_()->edit($id);
        return $this->responseHandler($response);
    }

    /**
     * Update operator record.
     *
     * @return \Illuminate\Http\JsonResponse
     *
     * @SWG\Post(
     *     path="/operators/{id}",
     *     description="بروزرسانی اپراتور",
     *     tags={"operator"},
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
     *          name="user_id",
     *          in="formData",
     *          type="number",
     *          description="شناسه کاربر",
     *          default="26026",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="sso_id",
     *          in="formData",
     *          type="number",
     *          description="شناسه  sso",
     *          default="10002",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="type",
     *          in="formData",
     *          type="string",
     *          description="نوع",
     *          default="401200",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="tsp_serial",
     *          in="formData",
     *          type="integer",
     *          description="شناسه tsp",
     *          default="126",
     *          required=true,
     *          enum={"tsp_operator", "tsp_admin"}
     *     ),
     *     @SWG\Parameter(
     *          name="first_name",
     *          in="formData",
     *          type="string",
     *          description="نام",
     *          default="کاووس",
     *          required=true,
     *     ),
     *     @SWG\Parameter(
     *          name="last_name",
     *          in="formData",
     *          type="string",
     *          description="نام خانوادگی",
     *          default="قبادیان",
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

    public function update(OperatorRequest $request, $id)
    {
        $payload = $request->only($this->_fillable);
        $response = Operator::_()->updateRow($payload, $id);
        return $this->responseHandler($response);
    }

}
