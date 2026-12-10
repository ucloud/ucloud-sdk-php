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
namespace UCloud\Ipv6gw\Apis;

use UCloud\Core\Response\Response;
use UCloud\Ipv6gw\Models\IPv6GateWayInfo;

class DescribeIpv6GatewaysResponse extends Response
{
    

    /**
     * TotalCount: Ipv6Gateway总数。指定Ipv6GatewayIds / VPCId时，返回数量受限
     *
     * @return integer|null
     */
    public function getTotalCount()
    {
        return $this->get("TotalCount");
    }

    /**
     * TotalCount: Ipv6Gateway总数。指定Ipv6GatewayIds / VPCId时，返回数量受限
     *
     * @param int $totalCount
     */
    public function setTotalCount($totalCount)
    {
        $this->set("TotalCount", $totalCount);
    }

    /**
     * Ipv6GatewayInfos: ipv6网关信息列表
     *
     * @return IPv6GateWayInfo[]|null
     */
    public function getIpv6GatewayInfos()
    {
        $items = $this->get("Ipv6GatewayInfos");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new IPv6GateWayInfo($item));
        }
        return $result;
    }

    /**
     * Ipv6GatewayInfos: ipv6网关信息列表
     *
     * @param IPv6GateWayInfo[] $ipv6GatewayInfos
     */
    public function setIpv6GatewayInfos(array $ipv6GatewayInfos)
    {
        $result = [];
        foreach ($ipv6GatewayInfos as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }
}
