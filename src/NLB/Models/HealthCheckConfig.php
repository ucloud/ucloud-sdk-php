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

class HealthCheckConfig extends Response
{
    

    /**
     * Enabled: 是否开启健康检查功能。
     *
     * @return boolean|null
     */
    public function getEnabled()
    {
        return $this->get("Enabled");
    }

    /**
     * Enabled: 是否开启健康检查功能。
     *
     * @param boolean $enabled
     */
    public function setEnabled($enabled)
    {
        $this->set("Enabled", $enabled);
    }

    /**
     * Port: 健康检查探测端口说明：限定取值：[1-65535]
     *
     * @return integer|null
     */
    public function getPort()
    {
        return $this->get("Port");
    }

    /**
     * Port: 健康检查探测端口说明：限定取值：[1-65535]
     *
     * @param int $port
     */
    public function setPort($port)
    {
        $this->set("Port", $port);
    }

    /**
     * Type: 健康检查方式限定取值："Port"/"UDP"/"Ping" /"HTTP"默认值：“Port”
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->get("Type");
    }

    /**
     * Type: 健康检查方式限定取值："Port"/"UDP"/"Ping" /"HTTP"默认值：“Port”
     *
     * @param string $type
     */
    public function setType($type)
    {
        $this->set("Type", $type);
    }

    /**
     * Interval: 健康检查间隔时间限定取值：[1-60] 单位秒默认 2s
     *
     * @return integer|null
     */
    public function getInterval()
    {
        return $this->get("Interval");
    }

    /**
     * Interval: 健康检查间隔时间限定取值：[1-60] 单位秒默认 2s
     *
     * @param int $interval
     */
    public function setInterval($interval)
    {
        $this->set("Interval", $interval);
    }

    /**
     * MinSuccess: 健康检查最小成功数限定取值：[1-10] 默认 3
     *
     * @return integer|null
     */
    public function getMinSuccess()
    {
        return $this->get("MinSuccess");
    }

    /**
     * MinSuccess: 健康检查最小成功数限定取值：[1-10] 默认 3
     *
     * @param int $minSuccess
     */
    public function setMinSuccess($minSuccess)
    {
        $this->set("MinSuccess", $minSuccess);
    }

    /**
     * MaxFail: 健康检查最大失败数限定取值：[1-10] 默认 3
     *
     * @return integer|null
     */
    public function getMaxFail()
    {
        return $this->get("MaxFail");
    }

    /**
     * MaxFail: 健康检查最大失败数限定取值：[1-10] 默认 3
     *
     * @param int $maxFail
     */
    public function setMaxFail($maxFail)
    {
        $this->set("MaxFail", $maxFail);
    }

    /**
     * ReqMsg: UDP" 检查模式的请求字符串"HTTP" 检查模式的请求 json 字符串
     *
     * @return string|null
     */
    public function getReqMsg()
    {
        return $this->get("ReqMsg");
    }

    /**
     * ReqMsg: UDP" 检查模式的请求字符串"HTTP" 检查模式的请求 json 字符串
     *
     * @param string $reqMsg
     */
    public function setReqMsg($reqMsg)
    {
        $this->set("ReqMsg", $reqMsg);
    }

    /**
     * ResMsg: "UDP" 检查模式的预期响应字符串"HTTP" 检查模式的响应状态码
     *
     * @return string|null
     */
    public function getResMsg()
    {
        return $this->get("ResMsg");
    }

    /**
     * ResMsg: "UDP" 检查模式的预期响应字符串"HTTP" 检查模式的响应状态码
     *
     * @param string $resMsg
     */
    public function setResMsg($resMsg)
    {
        $this->set("ResMsg", $resMsg);
    }
}
