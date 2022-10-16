<?php

namespace App\Http\Controllers;

use App\Business;
use App\BusinessProcess;
use App\Collection;
use App\Process;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    protected $rules = [
        'api_token' => 'required',
        'website' => 'required',
        'footer' => "required",
        'collection_id' => "required",
        'panel' => 'required',
        'client_id' => 'required',
        "environment" => "required",
        'client_secret' => 'required',
        'name' => 'required',
        'slug' => 'required',
        'full_name' => 'required',
    ];

    public function starter(){
        return view("business.starter",[
            "totalBusinesses" => Business::count(),
            "totalProcesses" => Process::count(),
            "totalPendingProcesses" => BusinessProcess::where("status", "pending")->count(),
            "totalActiveProcesses" => BusinessProcess::where("status", "ended")->count(),
        ]);
    }


    public function index()
    {
        $rows = Business::orderBy("id");

        if(!empty(request()->get("name"))){
            $rows = Business::where("name", "like", "%". request()->get("name")."%")
                ->orWhere("name", "like", request()->get("name") . "%")
                ->orWhere("name", "like", "%" . request()->get("name"));
        }

        $rows = $rows->paginate(50);

        return view("business.index", compact("rows"));
    }

    public function create()
    {
        $collections = Collection::all();

        return view("business.create", compact("collections"));
    }

    public function store(Request $request)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        Business::create($data);

        return redirect()->route("business_deploy_index");
    }

    public function view($id)
    {
        $row = Business::find($id);
        $collections = Collection::all();

        return view("business.create", compact("row", "collections"));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        Business::find($id)->update($data);

        return redirect()->route("business_deploy_index");
    }
}
