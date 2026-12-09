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
use UCloud\NLB\Models\NetworkLoadBalancer;
use UCloud\NLB\Models\IPInfo;
use UCloud\NLB\Models\Listener;
use UCloud\NLB\Models\HealthCheckConfig;
use UCloud\NLB\Models\Target;

class DescribeNetworkLoadBalancersResponse extends Response
{
    

    /**
     * TotalCount: 满足条件的负载均衡实例总数
     *
     * @return integer|null
     */
    public function getTotalCount()
    {
        return $this->get("TotalCount");
    }

    /**
     * TotalCount: 满足条件的负载均衡实例总数
     *
     * @param int $totalCount
     */
    public function setTotalCount($totalCount)
    {
        $this->set("TotalCount", $totalCount);
    }

    /**
     * NLBs: 返回的负载均衡实例列表
     *
     * @return NetworkLoadBalancer[]|null
     */
    public function getNLBs()
    {
        $items = $this->get("NLBs");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new NetworkLoadBalancer($item));
        }
        return $result;
    }

    /**
     * NLBs: 返回的负载均衡实例列表
     *
     * @param NetworkLoadBalancer[] $nlBs
     */
    public function setNLBs(array $nlBs)
    {
        $result = [];
        foreach ($nlBs as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }
}
