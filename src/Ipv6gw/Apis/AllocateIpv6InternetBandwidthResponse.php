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

class AllocateIpv6InternetBandwidthResponse extends Response
{
    

    /**
     * InternetBandwidthId: 开通公网带宽后，对应的公网带宽实例 ID。
     *
     * @return string|null
     */
    public function getInternetBandwidthId()
    {
        return $this->get("InternetBandwidthId");
    }

    /**
     * InternetBandwidthId: 开通公网带宽后，对应的公网带宽实例 ID。
     *
     * @param string $internetBandwidthId
     */
    public function setInternetBandwidthId($internetBandwidthId)
    {
        $this->set("InternetBandwidthId", $internetBandwidthId);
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
}
