<?php
/**
 * Copyright 2026 UCloud Technology Co., Ltd.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace UCloud\UAIModelverse\Apis;

use UCloud\Core\Response\Response;
use UCloud\UAIModelverse\Models\BatchUpdateUMInferApikeyResult;
use UCloud\UAIModelverse\Models\BatchUpdateAPIKeyResult;

class BatchUpdateUMInferAPIKeyResponse extends Response
{
    

    /**
     * Data: 最终返回结果
     *
     * @return BatchUpdateUMInferApikeyResult|null
     */
    public function getData()
    {
        return new BatchUpdateUMInferApikeyResult($this->get("Data"));
    }

    /**
     * Data: 最终返回结果
     *
     * @param BatchUpdateUMInferApikeyResult $data
     */
    public function setData(array $data)
    {
        $this->set("Data", $data->getAll());
    }
}
