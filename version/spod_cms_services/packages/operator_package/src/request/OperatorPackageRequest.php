<?php

namespace Cms\Packages\operator_package\src\request;

use Cms\System\Http\Requests\FormRequestCustomize ;

class OperatorPackageRequest extends FormRequestCustomize
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string' ,
            'numbers' => 'required|integer'
        ];
    }
}
