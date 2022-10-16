<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Process extends Model
{
    protected $fillable = [
        "name",
        "request",
        "orders",
        "repetitive",
        "variables"
    ];


    public function collections()
    {
        return $this->hasMany(ProcessCollection::class);
    }

    public static function getProcessArguments($row, $fixed  = false)
    {
        preg_match_all("/\[.*?\]/", $row->request, $arguments);

        $arguments = array_first($arguments);
        $elements = [];
        $fixedElements = [];

        $businessProcesses = BusinessProcess::where([
            "business_id" => request("business_id"),
            "process_id" => $row->id
        ])->first();


        array_pop($arguments);


        if (!empty($arguments)) {
            foreach ($arguments as $ar => $argument) {

                $argument = str_replace(['[', ']'], ['', ''], $argument);
                $argument = str_replace('"', '', $argument);

                $currentVariable = BusinessVariable::where([
                    "business_process_id" => $businessProcesses->id ?? 0,
                    "name" => $argument
                ])->first();

                $content = [
                    "id" => $currentVariable->id ?? "",
                    "type" => $currentVariable->type ?? "",
                    "value" => $currentVariable->value ?? "",
                    "name" => $argument,
                ];

                $vars = json_decode($row->variables, true);
                if (!empty($vars)) {
                    foreach ($vars as $v => $var) {
                        $var["name"] = $v;
                        $vars[$v] = $var;
                    }
                }

                if (!empty($argument)) {
                    if (str_contains($argument, "fixed_") && $fixed) {
                        if (!empty($vars[$content["name"]]) && !empty($vars)) {
                            $fixedElements[$ar] = $vars[$content["name"]];
                        } else {
                            $fixedElements[$ar] = $content;
                        }
                    } elseif (!$fixed && !str_contains($argument, "fixed_")) {
                        $elements[$ar] = $content;
                    }
                }
            }
        }

        sort($elements);

        sort($fixedElements);

        return !empty($fixedElements) ? $fixedElements :  $elements;
    }



}
