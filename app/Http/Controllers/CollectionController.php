<?php

namespace App\Http\Controllers;

use App\Collection;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    protected $rules = [
        'name' => 'required',
    ];

    public function index()
    {
        $rows = Collection::orderBy("id")->paginate(50);

        return view("collection.index", compact("rows"));
    }

    public function create()
    {
        return view("collection.create");
    }

    public function store(Request $request)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        Collection::create($data);

        return redirect()->route("collection_deploy_index");
    }

    public function view($id)
    {
        $row = Collection::find($id);
        return view("collection.create", compact("row"));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        Collection::find($id)->update($data);

        return redirect()->route("collection_deploy_index");
    }
}
