<?php

namespace App\Http\Controllers;

use Fanap\Platform\shared\Input;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Response as ResponseFacade;
use L5Swagger\Exceptions\L5SwaggerException;
use L5Swagger\GeneratorFactory;

class SwaggerController extends BaseController
{
    /**
     * @var GeneratorFactory
     */
    protected $generatorFactory;

    public function __construct(GeneratorFactory $generatorFactory)
    {
        $this->generatorFactory = $generatorFactory;
    }

    /**
     * Dump api-docs content endpoint. Supports dumping a json, or yaml file.
     *
     * @param \Illuminate\Http\Request $request
     * @param  string  $file
     * @return \Illuminate\Http\Response
     *
     * @throws L5SwaggerException
     */
    public function docs(Request $request, string $file = null)
    {
        $documentation = request()->get('documentation');
        $config = request()->get('config');

        $targetFile = $config['paths']['docs_json'] ?? 'api-docs.json';
        $yaml = false;

        if (! is_null($file)) {
            $targetFile = $file;
            $parts = explode('.', $file);

            if (! empty($parts)) {
                $extension = array_pop($parts);
                $yaml = strtolower($extension) === 'yaml';
            }
        }

        $filePath = $config['paths']['docs'].'/'.$targetFile;

        if ($config['generate_always']) {
            $generator = $this->generatorFactory->make($documentation);

            try {
                $generator->generateDocs();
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

        if (! file_exists($filePath)) {
            abort(404, sprintf('Unable to locate documentation file at: "%s"', $filePath));
        }

        $content = File::get($filePath);

        if ($yaml) {
            return ResponseFacade::make($content, 200, [
                'Content-Type' => 'application/yaml',
                'Content-Disposition' => 'inline',
            ]);
        }

        return ResponseFacade::make($content, 200, [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Display Swagger API page.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function api(Request $request)
    {
        $prepareData = $this->prepareFilters();
        $documentation = request()->get('documentation');
        $config = request()->get('config');
        if ($proxy = $config['proxy']) {
            if (! is_array($proxy)) {
                $proxy = [$proxy];
            }
            Request::setTrustedProxies($proxy, Request::HEADER_X_FORWARDED_ALL);
        }

        $urlToDocs = $this->generateDocumentationFileURL($documentation, $config);
        $useAbsolutePath = config('l5-swagger.documentations.'.$documentation.'.paths.use_absolute_path', true);

        // Need the / at the end to avoid CORS errors on Homestead systems.
        return ResponseFacade::make(
            view('l5-swagger::index', [
                'documentation' => $documentation,
                'secure' => RequestFacade::secure(),
                'filter' => $prepareData['filter'],
                'tags' => isset($prepareData['tags']) ? $prepareData['tags'] : null,
                'urlToDocs' => $urlToDocs,
                'operationsSorter' => $config['operations_sort'],
                'configUrl' => $config['additional_config_url'],
                'validatorUrl' => $config['validator_url'],
                'useAbsolutePath' => $useAbsolutePath,
            ]),
            200
        );
    }

    /**
     * Display Oauth2 callback pages.
     *
     * @param  Request  $request
     * @return string
     *
     * @throws L5SwaggerException
     */
    public function oauth2Callback(Request $request)
    {
        $documentation = $request->offsetGet('documentation');

        return File::get(swagger_ui_dist_path($documentation, 'oauth2-redirect.html'));
    }

    /**
     * Generate URL for documentation file.
     *
     * @param  string  $documentation
     * @param  array  $config
     * @return string
     */
    protected function generateDocumentationFileURL(string $documentation, array $config)
    {
        $fileUsedForDocs = $config['paths']['docs_json'] ?? 'api-docs.json';

        if (! empty($config['paths']['format_to_use_for_docs'])
            && $config['paths']['format_to_use_for_docs'] === 'yaml'
            && $config['paths']['docs_yaml']
        ) {
            $fileUsedForDocs = $config['paths']['docs_yaml'];
        }

        $useAbsolutePath = config('l5-swagger.documentations.'.$documentation.'.paths.use_absolute_path', true);

        return route(
            'l5-swagger.'.$documentation.'.docs',
            $fileUsedForDocs,
            $useAbsolutePath
        );
    }

    private function prepareFilters()
    {
        // prepare filter api by tags, each api in one page
        $targetFile = config('l5-swagger.documentations.default.paths.docs_json', 'api-docs.json');
        $filePath = config('l5-swagger.defaults.paths.docs') . '/' . $targetFile;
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
