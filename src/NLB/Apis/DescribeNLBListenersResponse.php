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
namespace UCloud\NLB\Apis;

use UCloud\Core\Response\Response;
use UCloud\NLB\Models\Listener;
use UCloud\NLB\Models\HealthCheckConfig;
use UCloud\NLB\Models\Target;

class DescribeNLBListenersResponse extends Response
{
    

    /**
     * TotalCount: 全部个数
     *
     * @return integer|null
     */
    public function getTotalCount()
    {
        return $this->get("TotalCount");
    }

    /**
     * TotalCount: 全部个数
     *
     * @param int $totalCount
     */
    public function setTotalCount($totalCount)
    {
        $this->set("TotalCount", $totalCount);
    }

    /**
     * Listeners: 返回的监听器列表
     *
     * @return Listener[]|null
     */
    public function getListeners()
    {
        $items = $this->get("Listeners");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new Listener($item));
        }
        return $result;
    }

    /**
     * Listeners: 返回的监听器列表
     *
     * @param Listener[] $listeners
     */
    public function setListeners(array $listeners)
    {
        $result = [];
        foreach ($listeners as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }
}
