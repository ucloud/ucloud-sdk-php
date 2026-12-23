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
namespace UCloud\UAIModelverse\Models;

use UCloud\Core\Response\Response;

class BatchUpdateUMInferApikeyResult extends Response
{
    

    /**
     * SuccessCount: 成功个数
     *
     * @return integer|null
     */
    public function getSuccessCount()
    {
        return $this->get("SuccessCount");
    }

    /**
     * SuccessCount: 成功个数
     *
     * @param int $successCount
     */
    public function setSuccessCount($successCount)
    {
        $this->set("SuccessCount", $successCount);
    }

    /**
     * FailedCount: 失败个数
     *
     * @return integer|null
     */
    public function getFailedCount()
    {
        return $this->get("FailedCount");
    }

    /**
     * FailedCount: 失败个数
     *
     * @param int $failedCount
     */
    public function setFailedCount($failedCount)
    {
        $this->set("FailedCount", $failedCount);
    }

    /**
     * Results: 每个key的更新结果
     *
     * @return BatchUpdateAPIKeyResult[]|null
     */
    public function getResults()
    {
        $items = $this->get("Results");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new BatchUpdateAPIKeyResult($item));
        }
        return $result;
    }

    /**
     * Results: 每个key的更新结果
     *
     * @param BatchUpdateAPIKeyResult[] $results
     */
    public function setResults(array $results)
    {
        $result = [];
        foreach ($results as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }
}
