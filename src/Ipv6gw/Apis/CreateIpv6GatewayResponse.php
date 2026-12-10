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

class CreateIpv6GatewayResponse extends Response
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
}
