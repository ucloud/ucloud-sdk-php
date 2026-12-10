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

use UCloud\Core\Request\Request;

class AllocateIpv6InternetBandwidthRequest extends Request
{
    public function __construct()
    {
        parent::__construct(["Action" => "AllocateIpv6InternetBandwidth"]);
        $this->markRequired("Region");
        $this->markRequired("ProjectId");
        $this->markRequired("Ipv6AddressId");
        $this->markRequired("Bandwidth");
    }

    

    /**
     * Region: 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *
     * @return string|null
     */
    public function getRegion()
    {
        return $this->get("Region");
    }

    /**
     * Region: 地域。 参见 [地域和可用区列表](https://docs.ucloud.cn/api/summary/regionlist)
     *
     * @param string $region
     */
    public function setRegion($region)
    {
        $this->set("Region", $region);
    }

    /**
     * ProjectId: 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *
     * @return string|null
     */
    public function getProjectId()
    {
        return $this->get("ProjectId");
    }

    /**
     * ProjectId: 项目ID。不填写为默认项目，子帐号必须填写。 请参考[GetProjectList接口](https://docs.ucloud.cn/api/summary/get_project_list)
     *
     * @param string $projectId
     */
    public function setProjectId($projectId)
    {
        $this->set("ProjectId", $projectId);
    }

    /**
     * Ipv6AddressId: Ipv6地址ID
     *
     * @return string|null
     */
    public function getIpv6AddressId()
    {
        return $this->get("Ipv6AddressId");
    }

    /**
     * Ipv6AddressId: Ipv6地址ID
     *
     * @param string $ipv6AddressId
     */
    public function setIpv6AddressId($ipv6AddressId)
    {
        $this->set("Ipv6AddressId", $ipv6AddressId);
    }

    /**
     * Bandwidth: 出向带宽峰值。带宽值范围[1, 2000]
     *
     * @return integer|null
     */
    public function getBandwidth()
    {
        return $this->get("Bandwidth");
    }

    /**
     * Bandwidth: 出向带宽峰值。带宽值范围[1, 2000]
     *
     * @param int $bandwidth
     */
    public function setBandwidth($bandwidth)
    {
        $this->set("Bandwidth", $bandwidth);
    }

    /**
     * PayMode: 付费模式；默认值："Bandwidth"；枚举值："Bandwidth" -> 带宽计费
     *
     * @return string|null
     */
    public function getPayMode()
    {
        return $this->get("PayMode");
    }

    /**
     * PayMode: 付费模式；默认值："Bandwidth"；枚举值："Bandwidth" -> 带宽计费
     *
     * @param string $payMode
     */
    public function setPayMode($payMode)
    {
        $this->set("PayMode", $payMode);
    }

    /**
     * ChargeType: 付费方式；默认值："Month";枚举值："Dynamic" -> 按时付费，"Month" -> 月付，"Year" ->年付，"Day" -> 天付
     *
     * @return string|null
     */
    public function getChargeType()
    {
        return $this->get("ChargeType");
    }

    /**
     * ChargeType: 付费方式；默认值："Month";枚举值："Dynamic" -> 按时付费，"Month" -> 月付，"Year" ->年付，"Day" -> 天付
     *
     * @param string $chargeType
     */
    public function setChargeType($chargeType)
    {
        $this->set("ChargeType", $chargeType);
    }

    /**
     * VPCId: vpcId；与Ipv6GatewayId二选一必填
     *
     * @return string|null
     */
    public function getVPCId()
    {
        return $this->get("VPCId");
    }

    /**
     * VPCId: vpcId；与Ipv6GatewayId二选一必填
     *
     * @param string $vpcId
     */
    public function setVPCId($vpcId)
    {
        $this->set("VPCId", $vpcId);
    }

    /**
     * Ipv6GatewayId: ipv6网关ID；与VPCId二选一必填
     *
     * @return string|null
     */
    public function getIpv6GatewayId()
    {
        return $this->get("Ipv6GatewayId");
    }

    /**
     * Ipv6GatewayId: ipv6网关ID；与VPCId二选一必填
     *
     * @param string $ipv6GatewayId
     */
    public function setIpv6GatewayId($ipv6GatewayId)
    {
        $this->set("Ipv6GatewayId", $ipv6GatewayId);
    }

    /**
     * Name: 资源名称；默认值："Ipv6InternetBandwidth"
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 资源名称；默认值："Ipv6InternetBandwidth"
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Tag: 业务组名称；默认值："Default"
     *
     * @return string|null
     */
    public function getTag()
    {
        return $this->get("Tag");
    }

    /**
     * Tag: 业务组名称；默认值："Default"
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
     * Quantity: 购买数量；默认值：1。 月付时，此参数传0，代表了购买至月末。
     *
     * @return integer|null
     */
    public function getQuantity()
    {
        return $this->get("Quantity");
    }

    /**
     * Quantity: 购买数量；默认值：1。 月付时，此参数传0，代表了购买至月末。
     *
     * @param int $quantity
     */
    public function setQuantity($quantity)
    {
        $this->set("Quantity", $quantity);
    }
}
