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
namespace UCloud\ULB\Apis;

use UCloud\Core\Response\Response;
use UCloud\ULB\Models\Listener;
use UCloud\ULB\Models\Certificate;
use UCloud\ULB\Models\StickinessConfigSet;
use UCloud\ULB\Models\HealthCheckConfigSet;
use UCloud\ULB\Models\Target;
use UCloud\ULB\Models\Rule;
use UCloud\ULB\Models\RuleCondition;
use UCloud\ULB\Models\HostConfigSet;
use UCloud\ULB\Models\PathConfigSet;
use UCloud\ULB\Models\HostConfigV2;
use UCloud\ULB\Models\HostUnit;
use UCloud\ULB\Models\PathConfigV2;
use UCloud\ULB\Models\CookieConfig;
use UCloud\ULB\Models\CookieUnit;
use UCloud\ULB\Models\HeaderConfig;
use UCloud\ULB\Models\HeaderUnit;
use UCloud\ULB\Models\MethodConfig;
use UCloud\ULB\Models\QueryStringConfig;
use UCloud\ULB\Models\QueryUnit;
use UCloud\ULB\Models\SourceIpConfig;
use UCloud\ULB\Models\RuleAction;
use UCloud\ULB\Models\ForwardConfigSet;
use UCloud\ULB\Models\ForwardTargetSet;
use UCloud\ULB\Models\FixedResponseConfigSet;
use UCloud\ULB\Models\InsertHeaderConfigSet;
use UCloud\ULB\Models\CorsConfigSet;
use UCloud\ULB\Models\RemoveHeaderConfigSet;
use UCloud\ULB\Models\ProxyBufferingConfig;
use UCloud\ULB\Models\BackendConnectionConfig;
use UCloud\ULB\Models\RespRuleCondition;
use UCloud\ULB\Models\RespCodeConfig;
use UCloud\ULB\Models\RespRuleAction;
use UCloud\ULB\Models\RemoveRespHeaderConfig;

class DescribeListenersResponse extends Response
{
    

    /**
     * TotalCount: 满足条件的负载均衡监听器总数
     *
     * @return integer|null
     */
    public function getTotalCount()
    {
        return $this->get("TotalCount");
    }

    /**
     * TotalCount: 满足条件的负载均衡监听器总数
     *
     * @param int $totalCount
     */
    public function setTotalCount($totalCount)
    {
        $this->set("TotalCount", $totalCount);
    }

    /**
     * Listeners: 负载均衡监听器信息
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
     * Listeners: 负载均衡监听器信息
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
