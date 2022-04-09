<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Process extends Model
{
    protected $fillable = [
        "name",
        "request"
    ];

    public static function getProcessArguments($row)
    {
        preg_match_all("/\[.*?\]/", $row->request, $arguments);

        $arguments = array_first($arguments);


        if (!empty($arguments)) {
            foreach ($arguments as $ar => $argument) {

                $argument = str_replace(['[', ']'], ['', ''], $argument);

                $currentVariable = BusinessVariable::where([
                    "business_process_id" => request("business_process_id", 0),
                    "name" => $argument
                ])->first();

                if (empty($argument)) {
                    unset($arguments[$ar]);
                } else {
                    $arguments[$ar] = [
                        "id" => $currentVariable->id ?? "",
                        "type" => $currentVariable->type ?? "",
                        "value" => $currentVariable->value ?? "",
                        "name" => $argument,
                    ];
                }
            }
        }

        return $arguments;
    }
}
