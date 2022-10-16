<?php

namespace App\Http\Controllers;

use App\Business;
use App\BusinessProcess;
use App\BusinessVariable;
use App\Collection;
use App\Process;
use App\ProcessCollection;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class ProcessController extends Controller
{
    protected $rules = [
        'name' => 'required',
        'collections' => 'array|required',
        'request' => 'required',
    ];

    public function getLastOrder()
    {

        $lastOrder = \App\Process::orderBy("orders", "desc")->first();

        $orderNumber = $lastOrder->orders ? $lastOrder->orders + 1 : 1;

        return $orderNumber;
    }

    public function index()
    {

        $rows = Process::with("collections.collection")->orderBy("orders", "asc");

        if (!empty(request()->get("name"))) {
            $rows = Process::where("name", "like", "%" . request()->get("name") . "%")
                ->orWhere("name", "like", request()->get("name") . "%")
                ->orWhere("name", "like", "%" . request()->get("name"));
        }

        $rows = $rows->paginate(1000);

        return view("process.index", compact("rows"));
    }

    public function create()
    {
        $parents = Process::all();
        $collections = Collection::all();

        $orderNumber = $this->getLastOrder();
        return view("process.create", compact("parents", "orderNumber", "collections"));
    }

    function is_rtl($string)
    {
        $rtl_chars_pattern = '/[\x{0590}-\x{05ff}\x{0600}-\x{06ff}]/u';
        return preg_match($rtl_chars_pattern, $string);
    }


    public function store(Request $request)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        $process = Process::create($data);

        ProcessCollection::where("process_id",  $process->id)->delete();

        foreach ($data["collections"] as $collection) {
            ProcessCollection::create([
                "process_id" => $process->id,
                "collection_id" => $collection,
            ]);
        }


        return redirect()->route("process_index");
    }

    public function view($id)
    {
        $parents = Process::all();

        $collections = Collection::all();

        $row = Process::where("id", $id)->first();

        $updateCollections = ProcessCollection::where("process_id", $id)->pluck("collection_id")->toArray();

        $orderNumber = $this->getLastOrder();

        return view("process.create", compact("row","updateCollections", "parents", "orderNumber", "collections"));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, $this->rules);

        $data = $request->all();

        if (!empty($data["variables"])) {
            $data["variables"] = json_encode($data["variables"]);
        }

        $process = Process::find($id);

        $process->update($data);

        ProcessCollection::where("process_id",  $process->id)->delete();

        foreach ($data["collections"] as $collection) {
            ProcessCollection::create([
                "process_id" => $process->id,
                "collection_id" => $collection,
            ]);
        }

        return redirect()->route("process_index");
    }

    public function running()
    {

        $processes = BusinessProcess::with("process")
            ->orderBy("orders", "asc")
            ->orderBy("index_value", "asc")
            ->where("status", "!=",  "ended")
            ->with("variables", "process")
            ->limit(50)
            ->get();

        foreach ($processes as $process) {


            $curl = $process->process->request;

            $mainVariables = json_decode($process->process->variables);

            $itemVariables = !empty($process->variables) ? $process->variables->toArray() : [];

            if (!empty($mainVariables)) {
                foreach ($mainVariables as  $varName => $var) {
                    $var->name = $varName;
                    array_push($itemVariables, (array) $var);
                }
            }

            $itemVariables = json_decode(json_encode($itemVariables));

            foreach ($itemVariables as $variable) {

                $setValue = null;

                switch ($variable->type) {

                    case "environment":
                    case "name":
                    case "slug":
                    case "full_name":
                    case "footer":
                    case "website":
                    case "panel":
                    case "api_token":
                    case "client_id":
                    case "client_secret":
                        $setValue = $process->business->{$variable->type};
                        break;

                    case "default":
                        $values = explode(',', $variable->value);
                        $setValue = $values[$process->index_value] ?? $values[0];
                        break;

                    case "file":
                        $values = explode(',', $variable->value);
                        $setValue = public_path("images/" . trim($values[$process->index_value] ?? $values[0]));
                        break;

                    default:

                        $parent_id = (int) str_replace("dynamic_", "", $variable->type);

                        try {

                            $responseParent = BusinessProcess::where([
                                "business_id" => $process->business_id,
                                "process_id" => $parent_id,
                                "status" => "ended"
                            ])->first();


                            if (!empty($responseParent->response)) {

                                $explodeResponse = json_decode($responseParent->response, true);

                                $replacers = explode("_", $variable->value);

                                if (array_first($replacers) == "fixed") {
                                    $j = end($replacers);
                                    $replacers  = explode(".", $replacers[1]);
                                } else {
                                    $replacers  = explode(".", $variable->value);
                                    $j = $process->index_value;
                                }

                                if (!is_array($explodeResponse)) {
                                    $setResponse = $explodeResponse;
                                } else {
                                    $setResponse = count($explodeResponse) > 1  ? $explodeResponse[$j] : $explodeResponse[0];
                                }

                                $value = json_decode($setResponse, true);

                                $arrayResult = !empty($value["result"]) ? $value["result"] : $value;
                                foreach ($replacers as $replace) {
                                    if (!empty($arrayResult[$replace])) {
                                        if (!is_array($arrayResult[$replace])) {
                                            $setValue = $arrayResult[$replace];
                                            break;
                                        }
                                    }
                                    $arrayResult = $arrayResult[$replace] ?? "";
                                }
                            }
                        } catch (Exception $e) {
                            dd("beforeRunning", $e->getMessage());
                        }
                }

                $curl = str_replace("[" . $variable->name . "]", $setValue, $curl);

                $curl = str_replace("\r", "", $curl);
            }


            try {

                $isGrant = false;
                if (str_contains($curl, 'grants')) {
                    $isGrant  = true;
                }

                preg_match('#https:\/\/.*#', $curl, $url);
                $urlDetails = parse_url($url[0]);
                if (!empty($urlDetails["query"])) {
                    $query = substr($urlDetails["query"], 0, -2);
                    if (!empty($query)) {
                        $newCurl = str_replace($query, "AAAAACCCCCCC", $curl);
                        $items = explode("&", $query);
                        foreach ($items as $i => $item) {
                            $val = explode("=", $item);
                            if ($this->is_rtl($val[1])) {
                                $val[1] = urlencode($val[1]);
                            }
                            $val = implode("=", $val);
                            $items[$i] = $val;
                        }
                        $items = implode("&", $items);
                        $curl = str_replace("AAAAACCCCCCC", $items, $newCurl);
                    }
                }

                $curlResponse = eval($curl);

                $response = $curlResponse["response"];

                $json = !empty($response) ? json_decode($response) : "";

                if (!empty($process->repetitive_id) && $process->repetitive_id > 0) {
                    $cloneProcess = $process;
                    $process = BusinessProcess::find($process->repetitive_id);
                }

                $failed = false;
                if (!empty($json->hasError) || !empty($json->error)) {
                    $failed = true;
                }
                if (($response == false || $response == "") && !$isGrant) {
                    $failed = true;
                }
                if ($curlResponse["info"] != 200) {
                    $failed = true;
                }

                if ($failed && !empty($cloneProcess)) {
                    $cloneProcess->response =  $response == false ? "" : $response;
                    $cloneProcess->status = "failed";
                    $cloneProcess->save();
                    return redirect()->route("variables_index");
                }

                if ($failed && empty($cloneProcess)) {
                    $process->response =  $response == false ? "" : $response;
                    $process->status = "failed";
                    $process->save();
                    return redirect()->route("variables_index");
                }

                $createResponse = [$response];

                if (!empty($process->response)) {
                    $createResponse = json_decode($process->response);
                    $createResponse[] = $response;
                }

                $process->response = $createResponse;

                $process->status = "ended";

                $process->save();

                if (!empty($cloneProcess)) {
                    $cloneProcess->status = "ended";
                    $cloneProcess->save();
                }
            } catch (Exception $e) {
                dd("afterRunning", $e->getMessage());
            }
        }

        return redirect()->route("variables_index");
    }
}
