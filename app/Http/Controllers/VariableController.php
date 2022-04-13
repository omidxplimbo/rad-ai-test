<?php

namespace App\Http\Controllers;

use App\BusinessProcess;
use App\BusinessVariable;
use App\Business;
use App\Collection;
use App\Process;
use Exception;
use Illuminate\Http\Request;

class VariableController extends Controller
{

    public function index()
    {

        $rows = BusinessProcess::with(["business"])->paginate();

        return view("variables.index", compact("rows"));
    }

    public function appendVariables($processes){
        if (!empty($processes)) {
            foreach ($processes as $p => $process) {
                $process->variables = Process::getProcessArguments($process, false);
                $process[$p] = $process;
            }
        }
        return $processes;
    }

    public function bulk()
    {
        $processes = $this->appendVariables(Process::orderBy("orders", "asc")->get());

        $business = Business::find(request("business_id"));

        return view("variables.bulk", compact("processes", "business"));
    }


    public function view($id)
    {
        $row = BusinessProcess::find($id);

        $processes = Process::where("id", $row->process_id)->get();

        $businesses = Business::all();

        return view("variables.create", compact("row", "id", "processes", "businesses"));
    }

    public function store(Request $request)
    {

        $data = $request->all();

        $currentProcesses = BusinessProcess::where("business_id", $data["business_id"])->get();

        foreach($currentProcesses as $currentProcess){
            BusinessVariable::where(["business_process_id" => $currentProcess->id])->delete();
            $currentProcess->delete();
        }

        if (!empty($data["processes"])) {
            foreach ($data["processes"] as $variableProcess) {
                $BusinessProcess = BusinessProcess::create([
                    "business_id" => $data["business_id"],
                    "process_id" => $variableProcess["process_id"],
                ]); 
                if (!empty($variableProcess["variables"])) {
                    $variables = $variableProcess["variables"];
                    $items = [];
                    foreach ($variables as $v => $variable) {
                        array_push($items, [
                            'name' => $v,
                            'business_process_id' => $BusinessProcess->id,
                            'type' =>  $variable["type"] ?? "default",
                            'value' =>  $variable["value"],
                        ]);
                    }
                    BusinessVariable::insert($items);
                }
            }
        }

        return redirect()->route("business_deploy_index");
    }

    public function remove($id)
    {

        $business  = BusinessProcess::find($id);

        BusinessVariable::where("business_process_id", $business->id)->delete();

        $business->delete();

        return redirect()->back();
    }

    public function arguments($id)
    {

        $row = Process::find($id);

        $fixed = request("fixed", false);

        $arguments = Process::getProcessArguments($row, $fixed);

        return response()->json([
            "arguments" => $arguments,
            "processes" => Process::all()
        ]);
    }

   
}
