<?php

namespace Cms\Packages\assigned_operator_package\src\request;

use Cms\System\Http\Requests\FormRequestCustomize ;

class AssignedOperatorPackageRequest extends FormRequestCustomize
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'operator_id' => 'required|integer' ,
            'package_id' => 'required|integer'
        ];
    }
}
