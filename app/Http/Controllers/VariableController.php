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

        $rows = BusinessProcess::with(["business"])->paginate(10);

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

    public function create()
    {
        $processes = Process::all();

        $businesses = Business::all();

        return view("variables.create", compact("processes", "businesses"));
    }

    public function bulk()
    {
        $processes = $this->appendVariables(Process::orderBy("orders", "desc")->get());
        
        $businesses = Business::all();

        return view("variables.bulk", compact("processes", "businesses"));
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

        $this->validate($request, [
            "business_id" => "required",
        ]);

        $data = $request->all();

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
                        if (empty($variable["type"])) {
                            return redirect()->back()->withErrors(['error' => 'لطفا فیلدهای نوع و مقدار را چک کنید']);
                        }
                        array_push($items, [
                            'name' => $v,
                            'business_process_id' => $BusinessProcess->id,
                            'type' =>  $variable["type"],
                            'value' =>  $variable["value"],
                        ]);
                    }
                    BusinessVariable::insert($items);
                }
            }
        }



        return redirect()->route("variables_index");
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
            "arguments" => $arguments
        ]);
    }

    public function update(Request $request, $id)
    {

        $data = $request->only([
            "business_id",
            "process_id",
            "orders",
            "status",
            "variables",
        ]);

        $this->validate($request, [
            "business_id" => "required",
            "process_id" => "required",
        ]);



        if (!empty($data["variables"])) {

            $variables = $data["variables"];
            unset($data["variables"]);
        }
        
        BusinessProcess::where("id", $id)->update($data);

        if(!empty($variables)){
            foreach ($variables as $v => $variable) {

                if (empty($variable["type"])) {
                    return redirect()->back()->withErrors(['error' => 'لطفا فیلدهای نوع و مقدار را چک کنید']);
                }

                if (empty($variable["value"]) && $variable["type"] == "default") {
                    return redirect()->back()->withErrors(['error' => 'لطفا مقدار فیلد سایر را وارد نمایید']);
                }

                BusinessVariable::where("id", $variable["id"])->update([
                    'name' => $v,
                    'business_process_id' => $id,
                    'type' =>  $variable["type"],
                    'value' =>  $variable["value"],
                ]);
            }
        }

        return redirect()->route("variables_index");
    }
}
