<?php

namespace App\Http\Controllers;

use Fanap\Platform\shared\Input;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Response;
use L5Swagger\Exceptions\L5SwaggerException;
use L5Swagger\Generator;

class SwaggerController extends BaseController
{
    /**
     * Dump api-docs content endpoint. Supports dumping a json, or yaml file.
     *
     * @param string $file
     *
     * @return \Response
     */
    public function docs(string $file = null)
    {
        $extension = 'json';
        $targetFile = config('l5-swagger.paths.docs_json', 'api-docs.json');

        if (!is_null($file)) {
            $targetFile = $file;
            $extension = explode('.', $file)[1];
        }

        $filePath = config('l5-swagger.paths.docs') . '/' . $targetFile;

        if (config('l5-swagger.generate_always') || !File::exists($filePath)) {
            try {
                Generator::generateDocs();
            } catch (\Exception $e) {
                Log::error($e);

                abort(
                    404,
                    sprintf(
                        'Unable to generate documentation file to: "%s". Please make sure directory is writable. Error: %s',
                        $filePath,
                        $e->getMessage()
                    )
                );
            }
        }

        $content = File::get($filePath);

        if ($extension === 'yaml') {
            return Response::make($content, 200, [
                'Content-Type' => 'application/yaml',
                'Content-Disposition' => 'inline',
            ]);
        }

        return Response::make($content, 200, [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Display Swagger API page.
     *
     * @return \Illuminate\Http\Response
     */
    public function api()
    {
        $prepareData = $this->prepareFilters();
        if ($proxy = config('l5-swagger.proxy')) {
            if (!is_array($proxy)) {
                $proxy = [$proxy];
            }
            \Illuminate\Http\Request::setTrustedProxies($proxy, \Illuminate\Http\Request::HEADER_X_FORWARDED_ALL);
        }
        // Need the / at the end to avoid CORS errors on Homestead systems.
        $response = Response::make(
            view('l5-swagger::index', [
                'secure' => Request::secure(),
                'filter' => $prepareData['filter'],
                'tags' => isset($prepareData['tags']) ? $prepareData['tags'] : null,
                'urlToDocs' => route('l5-swagger.docs', config('l5-swagger.paths.docs_json', 'api-docs.json')),
                'operationsSorter' => config('l5-swagger.operations_sort'),
                'configUrl' => config('l5-swagger.additional_config_url'),
                'validatorUrl' => config('l5-swagger.validator_url'),
            ]),
            200
        );
        return $response;
    }

    /**
     * Display Oauth2 callback pages.
     *
     * @return string
     * @throws L5SwaggerException
     */
    public function oauth2Callback()
    {
        return File::get(swagger_ui_dist_path('oauth2-redirect.html'));
    }

    private function prepareFilters()
    {
        // prepare filter api by tags, each api in one page
        $targetFile = config('l5-swagger.paths.docs_json', 'api-docs.json');
        $filePath = config('l5-swagger.paths.docs') . '/' . $targetFile;
        if (File::exists($filePath)) {
            $file = File::get($filePath);
            $data = json_decode($file, true);
            $result = [];
            $finalResult = [];
            foreach ($data as $key => $value) {
                if ($key == 'paths') {
                    foreach ($value as $key2 => $value2) {
                        array_push($result, $value2);
                    }
                }
            }
            foreach ($result as $key => $value) {
                foreach ($value as $key2 => $value2) {
                    foreach ($value2 as $key3 => $value3) {
                        if ($key3 == 'tags' && !in_array($value3[0], $finalResult)) {
                            array_push($finalResult, $value3[0]);
                        }
                    }
                }
            }
            $data['tags'] = $finalResult;
            $tags = $data['tags'];
            $data = json_encode($data);
            File::put($filePath, $data);
            foreach ($tags as $key => $value) {
                $tags[$key] = str_replace(' ', '-', $value);
            }
        }
        $filter = null;
        // set tag parameter to filter api
        if (!empty(Input::get('tag'))) {
            $filter = Input::get('tag');
            /*$filter = str_replace('-', ' ', $filter);*/
        }
        return ['filter' => $filter, 'tags' => $tags];
    }
}
