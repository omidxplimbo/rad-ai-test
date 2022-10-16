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

        $lastActive = BusinessProcess::where("status", "ended")->orderBy("orders", "desc")->first();

        $rows = BusinessProcess::with(["business"])->get();

        return view("variables.index", compact("rows", "lastActive"));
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

        $business = Business::find(request("business_id"));

        $processes = $this->appendVariables(Process::with("collections")->whereHas("collections", function($query) use( $business){
            $query->where("collection_id", $business->collection_id);
        })->orderBy("orders", "asc")->get());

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

                if ($variableProcess["status"] == "pending") {
                    $data["error"] = null;
                    $data["response"] = null;
                }

                $businessProcess = BusinessProcess::updateOrCreate($generate, $data);

                if ($process->repetitive > 1) {
                    for ($i = 1; $i < $process->repetitive; $i++) {
                        $lastBusinessProcess = BusinessProcess::where(["repetitive_id" => $businessProcess->id, "index_value" => $i])->first();
                        if (!empty($lastBusinessProcess)) {
                            $newProcess = $lastBusinessProcess;
                        } else {
                            $newProcess = $businessProcess->replicate();
                        }
                        $newProcess->repetitive_id = $businessProcess->id;
                        $newProcess->index_value = $i;
                        $newProcess->save();
                    }
                }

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

        $rows = BusinessProcess::where("business_id", $id)->get();

        if (!empty($rows)) {
            foreach ($rows as $row) {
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

    public function resetStatus($id, $status)
    {

        $reset = BusinessProcess::where("id", $id)->first();
        if ($status == "pending") {
            $reset->error = null;
            $reset->response = null;
        }
        $reset->status = $status;
        $reset->save();
        return redirect()->route("variables_index");
    }


    public function bulkUpdate($status)
    {

        if (!empty(request("items"))) {

            BusinessProcess::whereIn("id", request("items"))->update(["status" => $status]);
        }

        if (!empty(request("fromProcess")) && !empty(request("toProcess"))) {

            BusinessProcess::where("orders", ">=", request("fromProcess"))
                ->where("orders", "<=", request("toProcess"))
                ->update(["status" => $status]);
        }


        return redirect()->route("variables_index");
    }
}
