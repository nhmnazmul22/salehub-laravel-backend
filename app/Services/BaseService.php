<?php


namespace App\Services;
class BaseService
{

    public function prepareResourceData($data, $resourceClass): array
    {

        $result = $resourceClass::collection($data->items());

        $meta = [
            'currentPage' => $data->currentPage(),
            'lastPage' => $data->lastPage(),
            'perPage' => $data->perPage(),
            'total' => $data->total(),
        ];

        return compact('meta', 'result');
    }

}
