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

class ModifyIpv6InternetBandwidthRequest extends Request
{
    public function __construct()
    {
        parent::__construct(["Action" => "ModifyIpv6InternetBandwidth"]);
        $this->markRequired("Region");
        $this->markRequired("ProjectId");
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
     * InternetBandwidthId: ipv6公网带宽Id；与Ipv6AddressId二选一必填
     *
     * @return string|null
     */
    public function getInternetBandwidthId()
    {
        return $this->get("InternetBandwidthId");
    }

    /**
     * InternetBandwidthId: ipv6公网带宽Id；与Ipv6AddressId二选一必填
     *
     * @param string $internetBandwidthId
     */
    public function setInternetBandwidthId($internetBandwidthId)
    {
        $this->set("InternetBandwidthId", $internetBandwidthId);
    }

    /**
     * Ipv6AddressId: Ipv6地址 id；与InternetBandwidthId二选一必填
     *
     * @return string|null
     */
    public function getIpv6AddressId()
    {
        return $this->get("Ipv6AddressId");
    }

    /**
     * Ipv6AddressId: Ipv6地址 id；与InternetBandwidthId二选一必填
     *
     * @param string $ipv6AddressId
     */
    public function setIpv6AddressId($ipv6AddressId)
    {
        $this->set("Ipv6AddressId", $ipv6AddressId);
    }

    /**
     * Bandwidth: 要修改为的出向带宽峰值。带宽值范围[1, 2000]
     *
     * @return integer|null
     */
    public function getBandwidth()
    {
        return $this->get("Bandwidth");
    }

    /**
     * Bandwidth: 要修改为的出向带宽峰值。带宽值范围[1, 2000]
     *
     * @param int $bandwidth
     */
    public function setBandwidth($bandwidth)
    {
        $this->set("Bandwidth", $bandwidth);
    }
}
