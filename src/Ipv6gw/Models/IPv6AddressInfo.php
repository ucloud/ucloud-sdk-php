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
namespace UCloud\Ipv6gw\Models;

use UCloud\Core\Response\Response;

class IPv6AddressInfo extends Response
{
    

    /**
     * Ipv6AddressId: ipv6地址ID
     *
     * @return string|null
     */
    public function getIpv6AddressId()
    {
        return $this->get("Ipv6AddressId");
    }

    /**
     * Ipv6AddressId: ipv6地址ID
     *
     * @param string $ipv6AddressId
     */
    public function setIpv6AddressId($ipv6AddressId)
    {
        $this->set("Ipv6AddressId", $ipv6AddressId);
    }

    /**
     * Ipv6Address: ipv6地址
     *
     * @return string|null
     */
    public function getIpv6Address()
    {
        return $this->get("Ipv6Address");
    }

    /**
     * Ipv6Address: ipv6地址
     *
     * @param string $ipv6Address
     */
    public function setIpv6Address($ipv6Address)
    {
        $this->set("Ipv6Address", $ipv6Address);
    }

    /**
     * SubnetId: 子网ID
     *
     * @return string|null
     */
    public function getSubnetId()
    {
        return $this->get("SubnetId");
    }

    /**
     * SubnetId: 子网ID
     *
     * @param string $subnetId
     */
    public function setSubnetId($subnetId)
    {
        $this->set("SubnetId", $subnetId);
    }

    /**
     * PayMode: 付费模式。枚举值："Bandwidth" -> 带宽计费
     *
     * @return string|null
     */
    public function getPayMode()
    {
        return $this->get("PayMode");
    }

    /**
     * PayMode: 付费模式。枚举值："Bandwidth" -> 带宽计费
     *
     * @param string $payMode
     */
    public function setPayMode($payMode)
    {
        $this->set("PayMode", $payMode);
    }

    /**
     * InternetBandwidthId: ipv6外网带宽Id
     *
     * @return string|null
     */
    public function getInternetBandwidthId()
    {
        return $this->get("InternetBandwidthId");
    }

    /**
     * InternetBandwidthId: ipv6外网带宽Id
     *
     * @param string $internetBandwidthId
     */
    public function setInternetBandwidthId($internetBandwidthId)
    {
        $this->set("InternetBandwidthId", $internetBandwidthId);
    }

    /**
     * Bandwidth: 带宽值
     *
     * @return integer|null
     */
    public function getBandwidth()
    {
        return $this->get("Bandwidth");
    }

    /**
     * Bandwidth: 带宽值
     *
     * @param int $bandwidth
     */
    public function setBandwidth($bandwidth)
    {
        $this->set("Bandwidth", $bandwidth);
    }

    /**
     * ObjectId: 绑定的资源ID
     *
     * @return string|null
     */
    public function getObjectId()
    {
        return $this->get("ObjectId");
    }

    /**
     * ObjectId: 绑定的资源ID
     *
     * @param string $objectId
     */
    public function setObjectId($objectId)
    {
        $this->set("ObjectId", $objectId);
    }

    /**
     * ObjectType: 绑定对象资源类型
     *
     * @return string|null
     */
    public function getObjectType()
    {
        return $this->get("ObjectType");
    }

    /**
     * ObjectType: 绑定对象资源类型
     *
     * @param string $objectType
     */
    public function setObjectType($objectType)
    {
        $this->set("ObjectType", $objectType);
    }

    /**
     * ObjectName: 绑定对象名称
     *
     * @return string|null
     */
    public function getObjectName()
    {
        return $this->get("ObjectName");
    }

    /**
     * ObjectName: 绑定对象名称
     *
     * @param string $objectName
     */
    public function setObjectName($objectName)
    {
        $this->set("ObjectName", $objectName);
    }

    /**
     * OperatorName: 线路名称。枚举值: "ChinaMobile" -> 移动; "BGP" -> BGP; "Unicom" -> 联通; "Telecom" -> 电信
     *
     * @return string|null
     */
    public function getOperatorName()
    {
        return $this->get("OperatorName");
    }

    /**
     * OperatorName: 线路名称。枚举值: "ChinaMobile" -> 移动; "BGP" -> BGP; "Unicom" -> 联通; "Telecom" -> 电信
     *
     * @param string $operatorName
     */
    public function setOperatorName($operatorName)
    {
        $this->set("OperatorName", $operatorName);
    }

    /**
     * ChargeType: 收费类型
     *
     * @return string|null
     */
    public function getChargeType()
    {
        return $this->get("ChargeType");
    }

    /**
     * ChargeType: 收费类型
     *
     * @param string $chargeType
     */
    public function setChargeType($chargeType)
    {
        $this->set("ChargeType", $chargeType);
    }

    /**
     * Status: 状态。 枚举值:"Public" -> 已开启公网带宽; "Normal" -> 未开启公网带宽
     *
     * @return string|null
     */
    public function getStatus()
    {
        return $this->get("Status");
    }

    /**
     * Status: 状态。 枚举值:"Public" -> 已开启公网带宽; "Normal" -> 未开启公网带宽
     *
     * @param string $status
     */
    public function setStatus($status)
    {
        $this->set("Status", $status);
    }

    /**
     * ExpireTime: 过期时间
     *
     * @return integer|null
     */
    public function getExpireTime()
    {
        return $this->get("ExpireTime");
    }

    /**
     * ExpireTime: 过期时间
     *
     * @param int $expireTime
     */
    public function setExpireTime($expireTime)
    {
        $this->set("ExpireTime", $expireTime);
    }

    /**
     * Expire: 是否过期。 枚举值: "Expired" -> 过期; "UnExpired" -> 未过期; "UnKnown" -> 未知
     *
     * @return string|null
     */
    public function getExpire()
    {
        return $this->get("Expire");
    }

    /**
     * Expire: 是否过期。 枚举值: "Expired" -> 过期; "UnExpired" -> 未过期; "UnKnown" -> 未知
     *
     * @param string $expire
     */
    public function setExpire($expire)
    {
        $this->set("Expire", $expire);
    }

    /**
     * AutoRenew: 是否自动续费。枚举值："Yes" -> 是; "No" -> 否; "UnKnown" -> 未知
     *
     * @return string|null
     */
    public function getAutoRenew()
    {
        return $this->get("AutoRenew");
    }

    /**
     * AutoRenew: 是否自动续费。枚举值："Yes" -> 是; "No" -> 否; "UnKnown" -> 未知
     *
     * @param string $autoRenew
     */
    public function setAutoRenew($autoRenew)
    {
        $this->set("AutoRenew", $autoRenew);
    }
}
