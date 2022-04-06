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

        $rows = BusinessProcess::with(["business", "collection"])->orderBy("orders", "asc")->paginate(10);

        return view("variables.index", compact("rows"));
    }


    public function create()
    {
        $processes = Process::all();

        $businesses = Business::all();

        $collections = Collection::all();

        return view("variables.create", compact("processes", "businesses", "collections"));
    }


    public function view($id)
    {
        $row = BusinessProcess::find($id);

        $processes = Process::where("id", $row->process_id)->get();

        $businesses = Business::all();

        $collections = Collection::all();


        return view("variables.create", compact("row", "id","processes", "businesses", "collections"));
    }

    public function store(Request $request)
    {

        $this->validate($request, [
            "business_id" => "required",
            "process_id" => "required",
            "collection_id" => "required",
        ]);

        $data = $request->all();

        $variables = $data["variables"];

        unset($data["variables"]);

        dd($variables);

        try{

            \DB::beginTransaction();

            $process = BusinessProcess::create($data);

            $items = [];
            foreach ($variables as $v => $variable) {

                if (empty($variable["type"])) {
                    return redirect()->back()->withErrors(['error' => 'لطفا فیلدهای نوع و مقدار را چک کنید']);
                }

                if (empty($variable["value"]) && $variable["type"] == "default") {
                    return redirect()->back()->withErrors(['error' => 'لطفا مقدار فیلد سایر را وارد نمایید']);
                }

                array_push($items, [
                    'name' => $v,
                    'business_process_id' => $process->id,
                    'type' =>  $variable["type"],
                    'value' =>  $variable["value"],
                ]);
            }

            BusinessVariable::insert($items);

            \DB::commit();

        }catch(Exception $e){

            \DB::rollback();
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

    public function arguments($id){

        $current = Process::find($id);
        preg_match_all("/\[.*?\]/", $current->request, $arguments);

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

        return response()->json([
            "arguments" => $arguments,
            "processes" => Process::all()
        ]);
        
    }



    public function update(Request $request, $id)
    {

        $data = $request->only([
            "business_id",
            "process_id",
            "orders",
            "collection_id",
            "status",
            "variables",
        ]);

        $this->validate($request, [
            "business_id" => "required",
            "process_id" => "required",
            "collection_id" => "required",
        ]);


        $variables = $data["variables"];

        unset($data["variables"]);

        BusinessProcess::where("id", $id)->update($data);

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

        return redirect()->route("variables_index");
    }


}
