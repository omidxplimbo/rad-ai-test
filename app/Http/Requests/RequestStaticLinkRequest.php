<?php

namespace App\Http\Requests;

use Core\System\Exceptions\CoreException;
use Core\System\Helper\ApiRepository;
use Fanap\Platform\traits\Logger;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class RequestStaticLinkRequest extends FormRequest
{
    use Logger;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $providedKey = $this->input('secretKey');
        $fileHash = $this->input('fileHash');
        $expectedKey = hash_hmac('sha256', $fileHash, env('OFFLINE_STREAM_CALLBACK_SECRET'));

        if (! hash_equals($expectedKey, $providedKey ?? "")) {
            throw new CoreException('Unauthorized');
        }
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fileHash' => ['required', 'string'],
            'clientId' => ['required', 'string'],
            'quality' => ['required', 'array'],
            'quality.*' => ['required', 'numeric'],
            'parentId' => ['required', 'string'],
            'radClientId' => ['required', 'string'],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $message = 'اطلاعات ارسال شده معتبر نیستند. لطفا فیلدها را بررسی کنید.';

        throw new CoreException($message);
    }



    protected function passedValidation(): void
    {
        $params = $this->all();
        $requestUrl = request()->server->get("PATH_INFO");
        $id = $this->logIdMaker();
        $logHeaders = (array) request()->headers;

        if (empty($logHeaders['_ott_'])) {
            $logHeaders['_ott_'] = Carbon::now('Asia/Tehran')->timestamp;
        }
        $secureHeaders = ApiRepository::_()->makeSecureString($logHeaders);

        ApiRepository::_()->podRequestLogger($id, $params['parentId'], $params['radClientId'], $requestUrl, json_encode($params), $params, $secureHeaders, "PUT", 'podspaceCallbackRequest');
    }

}
