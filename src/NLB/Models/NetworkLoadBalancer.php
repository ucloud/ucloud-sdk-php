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
namespace UCloud\NLB\Models;

use UCloud\Core\Response\Response;

class NetworkLoadBalancer extends Response
{
    

    /**
     * NLBId: 负载均衡实例的ID
     *
     * @return string|null
     */
    public function getNLBId()
    {
        return $this->get("NLBId");
    }

    /**
     * NLBId: 负载均衡实例的ID
     *
     * @param string $nlbId
     */
    public function setNLBId($nlbId)
    {
        $this->set("NLBId", $nlbId);
    }

    /**
     * Name: 负载均衡实例的名称
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 负载均衡实例的名称
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Tag: 负载均衡实例所属的业务组ID
     *
     * @return string|null
     */
    public function getTag()
    {
        return $this->get("Tag");
    }

    /**
     * Tag: 负载均衡实例所属的业务组ID
     *
     * @param string $tag
     */
    public function setTag($tag)
    {
        $this->set("Tag", $tag);
    }

    /**
     * Remark: 负载均衡实例的备注信息
     *
     * @return string|null
     */
    public function getRemark()
    {
        return $this->get("Remark");
    }

    /**
     * Remark: 负载均衡实例的备注信息
     *
     * @param string $remark
     */
    public function setRemark($remark)
    {
        $this->set("Remark", $remark);
    }

    /**
     * IPVersion: 负载均衡实例支持的IP协议版本
     *
     * @return string|null
     */
    public function getIPVersion()
    {
        return $this->get("IPVersion");
    }

    /**
     * IPVersion: 负载均衡实例支持的IP协议版本
     *
     * @param string $ipVersion
     */
    public function setIPVersion($ipVersion)
    {
        $this->set("IPVersion", $ipVersion);
    }

    /**
     * VPCId: 负载均衡实例所属的VPC资源ID
     *
     * @return string|null
     */
    public function getVPCId()
    {
        return $this->get("VPCId");
    }

    /**
     * VPCId: 负载均衡实例所属的VPC资源ID
     *
     * @param string $vpcId
     */
    public function setVPCId($vpcId)
    {
        $this->set("VPCId", $vpcId);
    }

    /**
     * SubnetId: 负载均衡实例所属的子网资源ID
     *
     * @return string|null
     */
    public function getSubnetId()
    {
        return $this->get("SubnetId");
    }

    /**
     * SubnetId: 负载均衡实例所属的子网资源ID
     *
     * @param string $subnetId
     */
    public function setSubnetId($subnetId)
    {
        $this->set("SubnetId", $subnetId);
    }

    /**
     * IPInfos: 绑定的IP信息
     *
     * @return IPInfo[]|null
     */
    public function getIPInfos()
    {
        $items = $this->get("IPInfos");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new IPInfo($item));
        }
        return $result;
    }

    /**
     * IPInfos: 绑定的IP信息
     *
     * @param IPInfo[] $ipInfos
     */
    public function setIPInfos(array $ipInfos)
    {
        $result = [];
        foreach ($ipInfos as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }

    /**
     * ForwardingMode: 负载均衡实例的转发模式
     *
     * @return string|null
     */
    public function getForwardingMode()
    {
        return $this->get("ForwardingMode");
    }

    /**
     * ForwardingMode: 负载均衡实例的转发模式
     *
     * @param string $forwardingMode
     */
    public function setForwardingMode($forwardingMode)
    {
        $this->set("ForwardingMode", $forwardingMode);
    }

    /**
     * ChargeType: 付费模式
     *
     * @return string|null
     */
    public function getChargeType()
    {
        return $this->get("ChargeType");
    }

    /**
     * ChargeType: 付费模式
     *
     * @param string $chargeType
     */
    public function setChargeType($chargeType)
    {
        $this->set("ChargeType", $chargeType);
    }

    /**
     * PurchaseValue: 有效期（计费）
     *
     * @return integer|null
     */
    public function getPurchaseValue()
    {
        return $this->get("PurchaseValue");
    }

    /**
     * PurchaseValue: 有效期（计费）
     *
     * @param int $purchaseValue
     */
    public function setPurchaseValue($purchaseValue)
    {
        $this->set("PurchaseValue", $purchaseValue);
    }

    /**
     * CreateTime: 负载均衡实例创建时间。格式为 Unix Timestamp
     *
     * @return integer|null
     */
    public function getCreateTime()
    {
        return $this->get("CreateTime");
    }

    /**
     * CreateTime: 负载均衡实例创建时间。格式为 Unix Timestamp
     *
     * @param int $createTime
     */
    public function setCreateTime($createTime)
    {
        $this->set("CreateTime", $createTime);
    }

    /**
     * Listeners:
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
     * Listeners:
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

    /**
     * Status: NLB 状态：Normal-正常；Closed-欠费停服；Deleted 已删除
     *
     * @return string|null
     */
    public function getStatus()
    {
        return $this->get("Status");
    }

    /**
     * Status: NLB 状态：Normal-正常；Closed-欠费停服；Deleted 已删除
     *
     * @param string $status
     */
    public function setStatus($status)
    {
        $this->set("Status", $status);
    }

    /**
     * AutoRenewEnabled: 是否开启自动续费
     *
     * @return boolean|null
     */
    public function getAutoRenewEnabled()
    {
        return $this->get("AutoRenewEnabled");
    }

    /**
     * AutoRenewEnabled: 是否开启自动续费
     *
     * @param boolean $autoRenewEnabled
     */
    public function setAutoRenewEnabled($autoRenewEnabled)
    {
        $this->set("AutoRenewEnabled", $autoRenewEnabled);
    }
}
