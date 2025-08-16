<?php

namespace App\Http\Requests\V1\Log;

use App\Enums\Enums\AppEnvEnum;
use App\Enums\Enums\LevelEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LogStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            /**
             * Project Key
             *
             * @var string $project_key
             *
             * @example 9de81091-2c49-4bdc-8b0d-0128af30c571
             */
            'project_key' => ['required', 'string', 'exists:projects,uuid'],
            /**
             * Log Timestamp
             *
             * @var string $log_timestamp
             *
             * @example 2023-10-01T12:00:00Z
             */
            'log_timestamp' => ['required', 'date_format:Y-m-d\TH:i:s\Z'],
            /**
             * Application Environment
             *
             * @var string $app_env
             *
             * @example production
             */
            'app_env' => ['required', 'string', Rule::enum(AppEnvEnum::class)],
            /**
             * Log LevelEnum
             *
             * @var string $level
             *
             * @example info
             */
            'level' => ['required', 'string', Rule::enum(LevelEnum::class)],
            /**
             * Class Name
             *
             * @var string $class_name
             *
             * @example App\Models\User
             */
            'class_name' => ['required', 'string', 'max:255'],
            /**
             * Method Name
             *
             * @var string $method_name
             *
             * @example welcome
             */
            'method_name' => ['required', 'string', 'max:255'],
            /**
             * Line Number
             *
             * @var int $line_number
             *
             * @example 42
             */
            'line_number' => ['required', 'integer', 'min:1'],
            /**
             * Log Message
             *
             * @var string $message
             *
             * @example User logged in successfully
             */
            'message' => ['nullable', 'string'],
            /**
             * Additional Data
             *
             * @var array $data
             *
             * @example {"user_id": 1, "action": "login"}
             */
            'data' => ['nullable', 'array'],
            /**
             * User Object
             *
             * @var array $user
             *
             * @example {"id": 1, "name": "John Doe", "email": "email@gmail.com"}
             */
            'user' => ['nullable', 'array']
        ];
    }
}
