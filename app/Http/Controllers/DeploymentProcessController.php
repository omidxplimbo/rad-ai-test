<?php

namespace App\Http\Controllers;

use App\BusinessProcess;
use App\BusinessProcessVariable;
use App\DeploymentBusiness;
use App\DeploymentProcess;
use Exception;
use Illuminate\Http\Request;

class DeploymentProcessController extends Controller
{
    protected $rules = [
        'name' => 'required',
        'request' => 'required',
    ];

    public function index()
    {
        $rows = DeploymentProcess::paginate(10);
        return view("deployment_process.index", compact("rows"));
    }

    public function create()
    {
        $parents = DeploymentProcess::all();
        return view("deployment_process.create", compact("parents"));
    }

    public function store(Request $request)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        DeploymentProcess::create($data);

        return redirect()->route("deployment_process_index");
    }

    public function view($id)
    {
        $parents = DeploymentProcess::all();

        $row = DeploymentProcess::find($id);

        return view("deployment_process.create", compact("row", "parents"));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        DeploymentProcess::find($id)->update($data);

        return redirect()->route("deployment_process_index");
    }

    function get_string_between($string, $start, $end)
    {
        $string = ' ' . $string;
        $ini = strpos($string, $start);
        if ($ini == 0) return '';
        $ini += strlen($start);
        $len = strpos($string, $end, $ini) - $ini;
        return substr($string, $ini, $len);
    }

    public function create_variables($id)
    {

        $current = DeploymentProcess::find($id);

        preg_match_all("/\[.*?\]/", $current->request, $arguments);

        $businessProcess = BusinessProcess::where('deployment_process_id', $id)->first();

        $arguments = array_first($arguments);

        if (!empty($arguments)) {
            foreach ($arguments as $ar => $argument) {
                $argument = str_replace(['[', ']'], ['', ''], $argument);
                if (empty($argument)) {
                    unset($arguments[$ar]);
                } else {
                    $arguments[$ar] = $argument;
                }
            }
        }

        $processes = DeploymentProcess::all();

        $businesses = DeploymentBusiness::all();

        return view("deployment_process_variables.create", compact("arguments", "businessProcess", "processes", "businesses", "id"));
    }


    public function variables($id)
    {

        $rows = BusinessProcess::with("business")->where("deployment_process_id", $id)->get();

        return view("deployment_process_variables.index", compact("rows", "id"));
    }

    public function variables_store(Request $request, $id)
    {

        try {

            $this->validate($request, [
                "business_id" => "required"
            ]);


            $data = $request->all();

            $process = BusinessProcess::create([
                "deployment_business_id" => $data["business_id"],
                "deployment_process_id" => $id,
            ]);

            $items = [];
            foreach ($data["variables"] as $v => $variable) {
                array_push($items, [
                    'name' => $v,
                    'business_process_id' => $process->id,
                    'type' =>  $variable["type"],
                    'value' =>  $variable["value"],
                ]);
            }

            BusinessProcessVariable::insert($items);

            return redirect()->back();
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function remove($id)
    {

        $business  = BusinessProcess::find($id);

        BusinessProcessVariable::where("business_process_id", $business->id)->delete();

        $business->delete();

        return redirect()->back();
    }


    public function running()
    {

        $processes = BusinessProcess::where("status", "!=",  "ended")->with("variables", "process")->get();

        foreach ($processes as $process) {

            $curl = $process->process->request;

            foreach ($process->variables as $variable) {

                $setValue = null;

                switch ($variable->type) {

                    case "environment":
                    case "api_token":
                    case "client_id":
                    case "client_secret":
                        $setValue = $process->business->{$variable->type};
                        break;

                    case "default":
                        $setValue = $variable->value;
                        break;

                    case "file":
                        $setValue = public_path("images/" . $variable->value);
                        break;

                    default:

                        $parent_id = (int) str_replace("dynamic_", "", $variable->type);

                        $responseParent = BusinessProcess::where([
                            "deployment_process_id" => $parent_id,
                            "status" => "ended"
                        ])->first();

                        if (!empty($responseParent->response)) {
                            $value = json_decode($responseParent->response, true);
                            $arrayResult = $value["result"];
                            if (is_array($value["result"])) {
                                $arrayResult = $value["result"][0];
                            }
                            // $replacers = explode(".", $variable->value);
                            // foreach($replacers as $replace){
                            //     dd($replace);
                            // }
                            $setValue = $arrayResult[$variable->value];
                        }
                }

                $curl = str_replace("[" . $variable->name . "]", $setValue, $curl);

                $curl = str_replace("\r", "", $curl);
            }
            
            dd($curl);

            $response = shell_exec($curl);

            $json = json_decode($response);


            $process->status = "ended";

            $process->response = $response;

            if (!empty($json->hasError) || !empty($json->error)) {
                $process->status = "failed";
                $process->save();
                break;
            }

            $process->save();

            dd(111);
        }
    }
}
