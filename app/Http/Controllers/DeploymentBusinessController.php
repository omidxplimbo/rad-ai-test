<?php

namespace App\Http\Controllers;

use App\DeploymentBusiness;
use Illuminate\Http\Request;

class DeploymentBusinessController extends Controller
{
    protected $rules = [
        'api_token' => 'required',
        'client_id' => 'required',
        "environment" => "required",
        'client_secret' => 'required',
        'name' => 'required',
    ];

    public function starter(){
        return view("deployment_business.starter");
    }

    public function index()
    {
        $rows = DeploymentBusiness::paginate(10);
        return view("deployment_business.index", compact("rows"));
    }

    public function create()
    {
        return view("deployment_business.create");
    }

    public function store(Request $request)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        DeploymentBusiness::create($data);

        return redirect()->route("deployment_business_index");
    }

    public function view($id)
    {
        $row = DeploymentBusiness::find($id);
        return view("deployment_business.create", compact("row"));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        DeploymentBusiness::find($id)->update($data);

        return redirect()->route("deployment_business_index");
    }
}
