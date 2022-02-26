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
        return view("deployment_process.create");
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
        $row = DeploymentProcess::find($id);
        return view("deployment_process.create", compact("row"));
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
                $arguments[$ar] = str_replace(['[', ']'], ['', ''], $argument);
            }
        }
        
        $processes = DeploymentProcess::all();

        $businesses = DeploymentBusiness::all();

        return view("deployment_process_variables.create", compact("arguments", "businessProcess", "processes", "businesses", "id"));
    }


    public function variables($id){

        $rows = BusinessProcess::with("business")->where("deployment_process_id", $id)->get();
        
        return view("deployment_process_variables.index", compact("rows", "id"));
    }

    public function variables_store(Request $request, $id)
    {

        try {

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

    public function remove($id){

        $business  = BusinessProcess::find($id);

        BusinessProcessVariable::where("business_process_id", $business->id)->delete();

        $business->delete();

        return redirect()->back();

        
    }
}
