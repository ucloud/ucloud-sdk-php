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

class Listener extends Response
{
    

    /**
     * ListenerId: 监听器的ID
     *
     * @return string|null
     */
    public function getListenerId()
    {
        return $this->get("ListenerId");
    }

    /**
     * ListenerId: 监听器的ID
     *
     * @param string $listenerId
     */
    public function setListenerId($listenerId)
    {
        $this->set("ListenerId", $listenerId);
    }

    /**
     * Name: 监听器的名称
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->get("Name");
    }

    /**
     * Name: 监听器的名称
     *
     * @param string $name
     */
    public function setName($name)
    {
        $this->set("Name", $name);
    }

    /**
     * Remark: 监听器的备注信息
     *
     * @return string|null
     */
    public function getRemark()
    {
        return $this->get("Remark");
    }

    /**
     * Remark: 监听器的备注信息
     *
     * @param string $remark
     */
    public function setRemark($remark)
    {
        $this->set("Remark", $remark);
    }

    /**
     * StartPort: 端口范围的起始端口
     *
     * @return integer|null
     */
    public function getStartPort()
    {
        return $this->get("StartPort");
    }

    /**
     * StartPort: 端口范围的起始端口
     *
     * @param int $startPort
     */
    public function setStartPort($startPort)
    {
        $this->set("StartPort", $startPort);
    }

    /**
     * EndPort: 端口范围的结束端口
     *
     * @return integer|null
     */
    public function getEndPort()
    {
        return $this->get("EndPort");
    }

    /**
     * EndPort: 端口范围的结束端口
     *
     * @param int $endPort
     */
    public function setEndPort($endPort)
    {
        $this->set("EndPort", $endPort);
    }

    /**
     * Protocol: 监听协议，限定取值："TCP"/"UDP"
     *
     * @return string|null
     */
    public function getProtocol()
    {
        return $this->get("Protocol");
    }

    /**
     * Protocol: 监听协议，限定取值："TCP"/"UDP"
     *
     * @param string $protocol
     */
    public function setProtocol($protocol)
    {
        $this->set("Protocol", $protocol);
    }

    /**
     * Scheduler: 负载均衡算法，限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin "
     *
     * @return string|null
     */
    public function getScheduler()
    {
        return $this->get("Scheduler");
    }

    /**
     * Scheduler: 负载均衡算法，限定取值："RoundRobin"/"SourceHash"/"LeastConn"/"WeightLeastConn "/"WeightRoundRobin "
     *
     * @param string $scheduler
     */
    public function setScheduler($scheduler)
    {
        $this->set("Scheduler", $scheduler);
    }

    /**
     * StickinessTimeout: 会话保持超时时间。单位：秒，0表示不开启会话保持
     *
     * @return integer|null
     */
    public function getStickinessTimeout()
    {
        return $this->get("StickinessTimeout");
    }

    /**
     * StickinessTimeout: 会话保持超时时间。单位：秒，0表示不开启会话保持
     *
     * @param int $stickinessTimeout
     */
    public function setStickinessTimeout($stickinessTimeout)
    {
        $this->set("StickinessTimeout", $stickinessTimeout);
    }

    /**
     * ForwardSrcIPMethod: 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     *
     * @return string|null
     */
    public function getForwardSrcIPMethod()
    {
        return $this->get("ForwardSrcIPMethod");
    }

    /**
     * ForwardSrcIPMethod: 传递源 IP 方法。限定取值："" / "None" / "Toa"/"ProxyProto"，空字符串和 None 代表关闭。
     *
     * @param string $forwardSrcIPMethod
     */
    public function setForwardSrcIPMethod($forwardSrcIPMethod)
    {
        $this->set("ForwardSrcIPMethod", $forwardSrcIPMethod);
    }

    /**
     * HealthCheckConfig: 健康检查相关配置
     *
     * @return HealthCheckConfig|null
     */
    public function getHealthCheckConfig()
    {
        return new HealthCheckConfig($this->get("HealthCheckConfig"));
    }

    /**
     * HealthCheckConfig: 健康检查相关配置
     *
     * @param HealthCheckConfig $healthCheckConfig
     */
    public function setHealthCheckConfig(array $healthCheckConfig)
    {
        $this->set("HealthCheckConfig", $healthCheckConfig->getAll());
    }

    /**
     * Targets: 服务节点信息
     *
     * @return Target[]|null
     */
    public function getTargets()
    {
        $items = $this->get("Targets");
        if ($items == null) {
            return [];
        }
        $result = [];
        foreach ($items as $i => $item) {
            array_push($result, new Target($item));
        }
        return $result;
    }

    /**
     * Targets: 服务节点信息
     *
     * @param Target[] $targets
     */
    public function setTargets(array $targets)
    {
        $result = [];
        foreach ($targets as $i => $item) {
            array_push($result, $item->getAll());
        }
        return $result;
    }

    /**
     * State: listener 健康状态，"Healthy"/"Unhealthy"/"PartialHealth"/"None"
     *
     * @return string|null
     */
    public function getState()
    {
        return $this->get("State");
    }

    /**
     * State: listener 健康状态，"Healthy"/"Unhealthy"/"PartialHealth"/"None"
     *
     * @param string $state
     */
    public function setState($state)
    {
        $this->set("State", $state);
    }

    /**
     * DeletionProtection: 是否开启删除保护
     *
     * @return boolean|null
     */
    public function getDeletionProtection()
    {
        return $this->get("DeletionProtection");
    }

    /**
     * DeletionProtection: 是否开启删除保护
     *
     * @param boolean $deletionProtection
     */
    public function setDeletionProtection($deletionProtection)
    {
        $this->set("DeletionProtection", $deletionProtection);
    }
}
