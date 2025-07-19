<?php

namespace App\Http\Requests;

use Core\System\Exceptions\CoreException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\File;

class RequestStaticLinkRequest extends FormRequest
{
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
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $message = 'اطلاعات ارسال شده معتبر نیستند. لطفا فیلدها را بررسی کنید.';

        throw new CoreException($message);
    }



    protected function passedValidation(): void
    {
        $this->writeCustomLog("callback-data | fileHash:" . $this->input('fileHash', ""), $this->all());
    }


    private function writeCustomLog($message, $data = [])
    {
        $logPath = storage_path('logs/offline_stream/custom_log.txt');

        // Ensure directory exists
        if (!File::exists(dirname($logPath))) {
            File::makeDirectory(dirname($logPath), 0755, true);
        }

        $timestamp = now("Asia/Tehran")->format('Y-m-d H:i:s');
        $context = json_encode($data);

        $logEntry = "[{$timestamp}] {$message} | {$context}" . PHP_EOL;

        File::append($logPath, $logEntry);
    }




}
