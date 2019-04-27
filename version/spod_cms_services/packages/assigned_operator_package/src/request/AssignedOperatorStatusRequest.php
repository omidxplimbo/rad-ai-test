<?php

namespace Cms\Packages\assigned_operator_package\src\request;

use Cms\System\Http\Requests\FormRequestCustomize ;

class AssignedOperatorStatusRequest extends FormRequestCustomize
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'status' => 'required|in:accept,reject',
            'license' => 'required|numeric|digits:9',
            'traverse_ocr_id' => 'required|integer'
        ];
    }
}
