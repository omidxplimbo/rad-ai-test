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

    public function appendVariables($processes)
    {
        if (!empty($processes)) {
            foreach ($processes as $p => $process) {
                $firstProcess  = BusinessProcess::where([
                    "business_id" => request("business_id"),
                    "process_id" => $process->id,
                ])->first();
                $process->variables = Process::getProcessArguments($process, false);
                $process->status = !empty($firstProcess->status) ? $firstProcess->status : "pending";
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

        if (!empty($data["processes"])) {
            foreach ($data["processes"] as $variableProcess) {

                $process = Process::find($variableProcess["process_id"]);

                $generate = [
                    "business_id" => $data["business_id"],
                    "process_id" => $variableProcess["process_id"],
                ];

                $data = [
                    "business_id" => $data["business_id"],
                    "process_id" => $variableProcess["process_id"],
                    "status" => $variableProcess["status"],
                    "orders" => $process->orders
                ];

                if($variableProcess["status"] == "pending"){
                    $data["response"] = null;
                }

                $businessProcess = BusinessProcess::updateOrCreate($generate, $data);

                if (!empty($variableProcess["variables"])) {
                    $variables = $variableProcess["variables"];
                    foreach ($variables as $v => $variable) {
                        BusinessVariable::updateOrCreate([
                            "business_process_id" => $businessProcess->id
                        ], [
                            'name' => $v,
                            'business_process_id' => $businessProcess->id,
                            'type' =>  $variable["type"] ?? "default",
                            'value' =>  $variable["value"],
                        ]);
                    }
                }
            }
        }
        return redirect()->route("business_deploy_index");
    }

    public function remove($id)
    {

        $rows  = BusinessProcess::where("business_id", $id)->get(); 
        
        if(!empty($rows)){
            foreach($rows as $row){
                BusinessVariable::where("business_process_id", $row->id)->delete();
                $row->delete();
            }
        }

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
