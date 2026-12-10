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
use UCloud\Ipv6gw\Models\IPv6AddressInfo;

class DescribeIpv6GatewayAttributeResponse extends Response
{
    

    /**
     * Ipv6GatewayId: ipv6网关ID
     *
     * @return string|null
     */
    public function getIpv6GatewayId()
    {
        return $this->get("Ipv6GatewayId");
    }

    /**
     * Ipv6GatewayId: ipv6网关ID
     *
     * @param string $ipv6GatewayId
     */
    public function setIpv6GatewayId($ipv6GatewayId)
    {
        $this->set("Ipv6GatewayId", $ipv6GatewayId);
    }

    /**
     * Name: 名称
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 名称
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Tag: 业务组
     *
     * @return string|null
     */
    public function getTag()
    {
        return $this->get("Tag");
    }

    /**
     * Tag: 业务组
     *
     * @param string $tag
     */
    public function setTag($tag)
    {
        $this->set("Tag", $tag);
    }

    /**
     * Remark: 备注
     *
     * @return string|null
     */
    public function getRemark()
    {
        return $this->get("Remark");
    }

    /**
     * Remark: 备注
     *
     * @param string $remark
     */
    public function setRemark($remark)
    {
        $this->set("Remark", $remark);
    }

    /**
     * VPCId: vpc ID
     *
     * @return string|null
     */
    public function getVPCId()
    {
        return $this->get("VPCId");
    }

    /**
     * VPCId: vpc ID
     *
     * @param string $vpcId
     */
    public function setVPCId($vpcId)
    {
        $this->set("VPCId", $vpcId);
    }

    /**
     * CreateTime: 创建时间
     *
     * @return integer|null
     */
    public function getCreateTime()
    {
        return $this->get("CreateTime");
    }

    /**
     * CreateTime: 创建时间
     *
     * @param int $createTime
     */
    public function setCreateTime($createTime)
    {
        $this->set("CreateTime", $createTime);
    }

    /**
     * TotalCount: 总数
     *
     * @return integer|null
     */
    public function getTotalCount()
    {
        return $this->get("TotalCount");
    }

    /**
     * TotalCount: 总数
     *
     * @param int $totalCount
     */
    public function setTotalCount($totalCount)
    {
        $this->set("TotalCount", $totalCount);
    }

    /**
     * Ipv6AddressInfos: 所有可出外网的ipv6地址信息
     *
     * @return IPv6AddressInfo[]|null
     */
    public function getIpv6AddressInfos()
    {
        $items = $this->get("Ipv6AddressInfos");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new IPv6AddressInfo($item));
        }
        return $result;
    }

    /**
     * Ipv6AddressInfos: 所有可出外网的ipv6地址信息
     *
     * @param IPv6AddressInfo[] $ipv6AddressInfos
     */
    public function setIpv6AddressInfos(array $ipv6AddressInfos)
    {
        $result = [];
        foreach ($ipv6AddressInfos as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }
}
