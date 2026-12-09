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
namespace UCloud\NLB\Params;

use UCloud\Core\Request\Request;

class CreateNLBListenerParamHealthCheckConfig extends Request
{
    

    /**
     * Port: 健康检查探测端口 说明： 限定取值：[1-65535]，Ping 探测下，端口可填 0
     *
     * @return integer|null
     */
    public function getPort()
    {
        return $this->get("Port");
    }

    /**
     * Port: 健康检查探测端口 说明： 限定取值：[1-65535]，Ping 探测下，端口可填 0
     *
     * @param int $port
     */
    public function setPort($port)
    {
        $this->set("Port", $port);
    }

    /**
     * Enabled: 是否开启健康检查功能。暂时不支持关闭，默认 true
     *
     * @return boolean|null
     */
    public function getEnabled()
    {
        return $this->get("Enabled");
    }

    /**
     * Enabled: 是否开启健康检查功能。暂时不支持关闭，默认 true
     *
     * @param boolean $enabled
     */
    public function setEnabled($enabled)
    {
        $this->set("Enabled", $enabled);
    }

    /**
     * Type: 健康检查方式 限定取值："Port"/"UDP"/"Ping" 默认值：“Port”，Ping 只允许 UDP 协议监听器设置
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->get("Type");
    }

    /**
     * Type: 健康检查方式 限定取值："Port"/"UDP"/"Ping" 默认值：“Port”，Ping 只允许 UDP 协议监听器设置
     *
     * @param string $type
     */
    public function setType($type)
    {
        $this->set("Type", $type);
    }

    /**
     * ReqMsg: UDP" 检查模式的请求字符串
     *
     * @return string|null
     */
    public function getReqMsg()
    {
        return $this->get("ReqMsg");
    }

    /**
     * ReqMsg: UDP" 检查模式的请求字符串
     *
     * @param string $reqMsg
     */
    public function setReqMsg($reqMsg)
    {
        $this->set("ReqMsg", $reqMsg);
    }

    /**
     * ResMsg: "UDP" 检查模式的预期响应字符串
     *
     * @return string|null
     */
    public function getResMsg()
    {
        return $this->get("ResMsg");
    }

    /**
     * ResMsg: "UDP" 检查模式的预期响应字符串
     *
     * @param string $resMsg
     */
    public function setResMsg($resMsg)
    {
        $this->set("ResMsg", $resMsg);
    }
}
