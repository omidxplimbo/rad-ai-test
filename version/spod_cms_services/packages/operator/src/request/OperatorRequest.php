<?php

namespace Cms\Packages\operator\src\request;

use Cms\System\Http\Requests\FormRequestCustomize ;

class OperatorRequest extends FormRequestCustomize
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'user_id' => 'required|numeric',
            'sso_id' => 'required|numeric',
            'type' => 'required|in:tsp_operator,tsp_admin',
            'tsp_serial' => 'required|numeric',
            'first_name' => 'required|string',
            'last_name' => 'required|string'
        ];
    }
}
